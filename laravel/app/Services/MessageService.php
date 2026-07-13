<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Services\Contracts\MessageServiceInterface;

class MessageService implements MessageServiceInterface
{
    public function __construct(
        private UserRepository $userRepository,
        private TelegramService $telegramService
    )
    {
    }

    // TODO: методы обработки сообщений
    public function process(array $message)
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
        print($text);
       // $this->processButton($text, $user);
    }

    public function processButton($command, $user)
    {
          switch ($command) {
              case 'start':
                  $this->telegramService->sendMessage($user->chat_id, 'Добро пожаловать');
                  break;
              default:
                  $this->telegramService->sendWithKeyboard($user->chat_id, 'Добро пожаловать! Какое действие вы хотите выполнить.', [
                      [
                          'text' => 'Записаться',
                          'callback_data' => 'sing_up'
                      ]
                  ]);
                  break;
          }
    }
}
