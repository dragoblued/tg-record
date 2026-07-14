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
        $text = $message['message']['text'] ?? $message['callback_query']['data'];
        print_r($message);
        $this->processButton($text, $user);
    }

    public function processButton(string $command, User $user): void
    {
        if ($command === 'sing_up') {
            print_r('res');
        } else {
            $webAppUrl = config('app.frontend_url', 'http://localhost:5173');
            $this->telegramService->sendWithWebApp(
                $user->chat_id,
                Text::WELCOME_ACTION_PROMPT->value,
                $webAppUrl,
                [
                    ['text' => ButtonText::SIGN_UP->value, 'callback_data' => 'sing_up'],
                    ['text' => ButtonText::ABOUT_US->value, 'callback_data' => 'about_us'],
                ],
            );
//            $this->telegramService->sendWithKeyboard($user->chat_id, Text::WELCOME_ACTION_PROMPT->value, [
//                [
//                    ['text' => ButtonText::SIGN_UP->value, 'callback_data' => 'sing_up'],
//                    ['text' => ButtonText::ABOUT_US->value, 'callback_data' => 'about_us'],
//                ],
//            ]);
        }
    }
}
