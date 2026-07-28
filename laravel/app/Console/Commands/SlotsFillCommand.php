<?php

namespace App\Console\Commands;

use App\Services\SlotService;
use Illuminate\Console\Command;

class SlotsFillCommand extends Command
{
    protected $signature = 'slots:fill';
    protected $description = 'Заполнить слоты до конца следующего месяца и удалить прошедшие';

    public function __construct(
        private SlotService $slotService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Удаление прошедших слотов...');
        $deleted = $this->slotService->deletePastSlots();
        $this->info("Удалено слотов: {$deleted}");

        $this->info('Заполнение слотов до конца следующего месяца...');
        $created = $this->slotService->fillSlotsToNextMonthEnd();
        $this->info("Создано слотов: {$created}");

        return Command::SUCCESS;
    }
}
