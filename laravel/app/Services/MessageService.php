<?php

namespace App\Services;

use App\Enums\ButtonText;
use App\Enums\Text;
use App\Models\User;
use App\Repositories\ServiceRepository;
use App\Repositories\UserRepository;
use App\Services\Contracts\MessageServiceInterface;
use Illuminate\Support\Facades\Cache;

class MessageService implements MessageServiceInterface
{
    public function __construct(
        private UserRepository    $userRepository,
        private TelegramService   $telegramService,
        private ServiceRepository $serviceRepository,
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
            return;
        }

        // Бронирование услуги
//        if ($data['type'] === 'booking') {
//            $booking = $this->serviceRepository->createBooking(
//                staffId: $data['staff_id'] ?? null,
//                serviceId: $data['service_id'],
//                slotId: $data['slot_id'],
//                date: $data['date'],
//                user: $user,
//            );
//
//            if ($booking) {
//                $this->telegramService->sendMessage(
//                    $user->chat_id,
//                    "✅ Запись подтверждена!\n" .
//                    "Услуга: {$booking['service_name']}\n" .
//                    ($booking['staff_name'] ? "Специалист: {$booking['staff_name']}\n" : '') .
//                    "Дата: {$booking['date']}\n" .
//                    "Время: {$booking['time']}",
//                );
//            } else {
//                $this->telegramService->sendMessage(
//                    $user->chat_id,
//                    "❌ Не удалось забронировать слот. Возможно, он уже занят.",
//                );
//            }
//            return;
//        }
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
                                'text' => '📄 Прочитать согласие',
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
