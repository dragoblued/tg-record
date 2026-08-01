<?php

namespace App\Services;

use App\Enums\ButtonText;
use App\Enums\CallbackAction;
use App\Enums\Text;
use App\Models\Slot;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\Contracts\MessageServiceInterface;
use Illuminate\Support\Carbon;

class MessageService implements MessageServiceInterface
{
    public function __construct(
        private UserRepository    $userRepository,
        private TelegramService   $telegramService,
    )
    {
    }

    // TODO: методы обработки сообщений
    public function process(array $message): void
    {
        $from = $message['message']['from'] ?? $message['callback_query']['from'];
        $user = $this->userRepository->findByLogin($from['username']);
        if (!$user) {
            $user = $this->userRepository->create([
                'login' => $from['username'],
                'chat_id' => $from['id'],
            ]);
        }

        // WebApp данные
        if (isset($message['message']['web_app_data'])) {
            $this->processWebAppData($message['message']['web_app_data']['data'], $user);
            return;
        }

        $text = $message['message']['text'] ?? $message['callback_query']['data'];
        print_r($message);
        $this->processButton($text, $user);
    }

    /**
     * Обработка данных из WebApp (sendData).
     */
    public function processWebAppData(string $rawData, User $user): void
    {
        $data = json_decode($rawData, true);
        if (!$data) {
            return;
        }

        // Пользователь принял согласие на обработку ПД
        if ($data['type'] === 'pd_agree') {
            $this->userRepository->markPdAgree($user);

            $this->telegramService->sendMessage(
                $user->chat_id,
                Text::PD_AGREE_CONFIRMED->value,
            );

            $this->sendBookingButton($user);
        }
    }

    public function processButton(string $command, User $user): void
    {
        // Пользователь нажал кнопку согласия
        if ($command === 'pd_agree_confirm') {
            $this->userRepository->markPdAgree($user);

            $this->telegramService->sendMessage(
                $user->chat_id,
                Text::PD_AGREE_CONFIRMED->value,
            );

            $this->sendBookingButton($user);
            return;
        }

        // Обработка подтверждения записи (Да)
        if (str_starts_with($command, CallbackAction::BOOKING_CONFIRM_YES->value)) {
            $slotId = CallbackAction::BOOKING_CONFIRM_YES->extractId($command);

            $slot = Slot::query()->where('id', $slotId)->first();

            if (!$slot) {
                $this->telegramService->sendMessage(
                    $user->chat_id,
                    '⚠️ Запись не найдена.',
                );
                return;
            }

            if ((string) $slot->user_id !== (string) $user->id) {
                $this->telegramService->sendMessage(
                    $user->chat_id,
                    '⚠️ Это сообщение не для вас.',
                );
                return;
            }

            $slot->update(['confirmed_at' => now()]);

            $serviceName = $slot->service?->name ?? 'Не указана';
            $staffName = $slot->staff?->name ?? 'Не указан';
            $startTime = Carbon::parse($slot->start_time)->format('H:i');
            $endTime = Carbon::parse($slot->end_time)->format('H:i');

            $this->telegramService->sendMessage(
                $user->chat_id,
                "✅ Запись подтверждена!\n" .
                "Услуга: {$serviceName}\n" .
                "Специалист: {$staffName}\n" .
                "Время: {$startTime} - {$endTime}\n" .
                "Ждём вас!",
            );
            return;
        }

        // Обработка отмены записи (Нет)
        if (str_starts_with($command, CallbackAction::BOOKING_CONFIRM_NO->value)) {
            $slotId = CallbackAction::BOOKING_CONFIRM_NO->extractId($command);

            $slot = Slot::query()->where('id', $slotId)->first();

            if (!$slot) {
                $this->telegramService->sendMessage(
                    $user->chat_id,
                    '⚠️ Запись не найдена.',
                );
                return;
            }

            if ((string) $slot->user_id !== (string) $user->id) {
                $this->telegramService->sendMessage(
                    $user->chat_id,
                    '⚠️ Это сообщение не для вас.',
                );
                return;
            }

            $serviceName = $slot->service?->name ?? 'Не указана';
            $staffName = $slot->staff?->name ?? 'Не указан';
            $startTime = Carbon::parse($slot->start_time)->format('H:i');
            $endTime = Carbon::parse($slot->end_time)->format('H:i');

            $slot->update(['user_id' => null, 'confirmed_at' => null]);

            $this->telegramService->sendMessage(
                $user->chat_id,
                "❌ Запись отменена:\n" .
                "Услуга: {$serviceName}\n" .
                "Специалист: {$staffName}\n" .
                "Время: {$startTime} - {$endTime}\n" .
                "Если передумаете — записывайтесь снова!",
            );
            return;
        }

        // Если согласие ещё не дано — показываем кнопку согласия
        if (!$this->userRepository->hasPdAgree($user)) {
            $this->sendPdAgreeButton($user);
            return;
        }

        $this->sendBookingButton($user);
    }

    /**
     * Отправить сообщение с ссылкой на страницу согласия и кнопкой принятия.
     */
    private function sendPdAgreeButton(User $user): void
    {
        $consentUrl = config('app.frontend_url', 'http://localhost:5173') . '/consent';

        $this->telegramService->sendMessage(
            $user->chat_id,
            Text::PD_AGREE_PROMPT->value,
            [
                'reply_markup' => [
                    'inline_keyboard' => [
                        [
                            [
                                'text' => ButtonText::READ_AGREE->value,
                                'url' => $consentUrl,
                            ],
                        ],
                        [
                            [
                                'text' => ButtonText::PD_AGREE->value,
                                'callback_data' => 'pd_agree_confirm',
                            ],
                        ],
                    ],
                ],
            ],
        );
    }

    /**
     * Отправить сообщение с кнопкой записи (WebApp).
     */
    private function sendBookingButton(User $user): void
    {
        $webAppUrl = config('app.frontend_url', 'http://localhost:5173');

        $this->telegramService->sendWithWebApp(
            $user->chat_id,
            Text::WELCOME_ACTION_PROMPT->value,
            $webAppUrl,
            [
                [
                    ['text' => ButtonText::ABOUT_US->value, 'callback_data' => 'about_us'],
                ],
            ],
        );
    }
}
