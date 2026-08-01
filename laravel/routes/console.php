<?php

use App\Services\SlotService;
use Illuminate\Foundation\Console\ClosureCommand;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    /** @var ClosureCommand $this */
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    $slotService = app(SlotService::class);
    $slotService->deletePastSlots();
    $slotService->fillSlotsToNextMonthEnd();
})->dailyAt('01:00');

// Отправка напоминаний о записи на завтра — каждый день в 18:00
Schedule::command('booking:confirm-tomorrow')->dailyAt('18:00');
