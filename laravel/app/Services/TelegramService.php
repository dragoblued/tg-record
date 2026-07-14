<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TelegramService
{
    protected string $baseUrl;
    protected string $token;

    public function __construct()
    {
        $this->token = config('services.telegram.bot_token');
        $this->baseUrl = "https://api.telegram.org/bot{$this->token}";
    }

    public function sendMessage(int|string $chatId, string $text, array $options = []): array
    {
        $payload = [
            'chat_id' => $chatId,
            'text' => $text,
            ...$options,
        ];

        $response = Http::post("{$this->baseUrl}/sendMessage", $payload);

        return $response->json();
    }

    public function getUpdates(int $offset = 0, int $limit = 100): array
    {
        $response = Http::get("{$this->baseUrl}/getUpdates", [
            'offset' => $offset,
            'limit' => $limit
        ]);
        return $response->json();
    }

    /**
     * Отправить сообщение с inline-клавиатурой.
     *
     * @param int|string $chatId
     * @param string $text
     * @param array $keyboard
     * @return array
     */
    public function sendWithKeyboard(int|string $chatId, string $text, array $keyboard): array
    {
        return $this->sendMessage($chatId, $text, [
            'reply_markup' => [
                'inline_keyboard' => $keyboard,
            ],
        ]);
    }

    /**
     * Обновить inline-клавиатуру в существующем сообщении.
     */
    public function editKeyboard(int $chatId, int $messageId, array $keyboard): array
    {
        $response = Http::post("{$this->baseUrl}/editMessageReplyMarkup", [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'reply_markup' => [
                'inline_keyboard' => $keyboard,
            ],
        ]);

        return $response->json();
    }

    /**
     * Отправить сообщение с WebApp-кнопкой.
     */
    public function sendWithWebApp(int|string $chatId, string $text, string $url, array $inlineKeyboard = []): array
    {
        $keyboard = [];

        // WebApp-кнопка
        $keyboard[] = [
            [
                'text' => $text,
                'web_app' => ['url' => $url],
            ],
        ];

        // Дополнительные inline-кнопки
        if (!empty($inlineKeyboard)) {
            $keyboard = array_merge($keyboard, $inlineKeyboard);
        }

        return $this->sendMessage($chatId, $text, [
            'reply_markup' => [
                'inline_keyboard' => $keyboard,
            ],
        ]);
    }
}
