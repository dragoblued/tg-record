<?php

namespace App\Console\Commands;

use App\Models\Slot;
use App\Repositories\SlotRepository;
use App\Services\SlotService;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class SendBookingConfirmationCommand extends Command
{
    protected $signature = 'booking:confirm-tomorrow';
    protected $description = 'Отправить пользователям напоминание о записи на завтра с кнопками подтверждения';

    public function __construct(
        private SlotService $slotService,
        private SlotRepository $slotRepository,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $tomorrow = Carbon::now()->addDay()->addDay()->format('Y-m-d');

        $slots = $this->slotRepository->getSlotsByDate($tomorrow);

        if ($slots->isEmpty()) {
            $this->info('Записей на завтра не найдено.');
            return Command::SUCCESS;
        }

        $this->info("Найдено записей: {$slots->count()}");

        foreach ($slots as $slot) {
            $this->slotService->completeSlot($slot);
        }

        $this->info("Отправлено подтверждений: {$slots->count()}");

        return Command::SUCCESS;
    }
}
