<?php

namespace App\Console\Commands;

use App\Services\Contracts\MessageServiceInterface;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class TelegramWebhook extends Command
{
    protected $signature = 'telegram:webhook';
    protected $description = 'Handle incoming telegram webhook updates';

    protected const CACHE_OFFSET_KEY = 'telegram_offset';

    public function __construct(
        protected TelegramService $telegramService,
        protected MessageServiceInterface $messageService,
    )
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Telegram webhook received');

        $offset = Cache::get(self::CACHE_OFFSET_KEY, 0);
        $response = $this->telegramService->getUpdates($offset);
        $messages = $response['result'] ?? [];

        foreach ($messages as $message) {
            $this->messageService->process($message);

            $offset = $message['update_id'] + 1;
            Cache::put(self::CACHE_OFFSET_KEY, $offset);
        }

        return Command::SUCCESS;
    }
}
