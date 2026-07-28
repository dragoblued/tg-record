<?php

namespace App\Services;

use App\Models\Slot;
use App\Models\Staff;
use App\Models\WorkHours;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SlotService
{
    /**
     * Заполнить слоты на ближайший месяц для всех мастеров.
     *
     * @param int $days количество дней вперёд (по умолчанию 30)
     * @return int количество созданных слотов
     */
    public function fillSlotsForMonth(int $days = 30): int
    {
        return $this->fillSlotsRange(Carbon::today(), Carbon::today()->addDays($days));
    }

    /**
     * Заполнить слоты до конца следующего месяца.
     */
    public function fillSlotsToNextMonthEnd(): int
    {
        $start = Carbon::today();
        $end = Carbon::today()->copy()->addMonthsNoOverflow(2)->endOfMonth();

        return $this->fillSlotsRange($start, $end);
    }

    /**
     * Удалить все прошедшие слоты (start_time < сегодня 00:00).
     */
    public function deletePastSlots(): int
    {
        $today = Carbon::today();

        return Slot::where('start_time', '<', $today)->delete();
    }

    /**
     * Заполнить слоты в заданном диапазоне дат.
     */
    protected function fillSlotsRange(Carbon $start, Carbon $end): int
    {
        $staffList = Staff::all();
        $totalSlots = 0;

        DB::transaction(function () use ($staffList, $start, $end, &$totalSlots) {
            foreach ($staffList as $staff) {
                $workHours = WorkHours::where('staff_id', $staff->id)->get();

                if ($workHours->isEmpty()) {
                    continue;
                }

                $current = $start->copy();

                while ($current->lte($end)) {
                    $weekday = $current->isoWeekday();

                    $dayWorkHours = $workHours->where('weekday', $weekday);

                    if ($dayWorkHours->isEmpty()) {
                        $current->addDay();
                        continue;
                    }

                    foreach ($dayWorkHours as $wh) {
                        $slotInterval = $this->parseInterval($wh->slot_interval);
                        $startOfDay = $current->copy()->setTimeFromTimeString($wh->start_time);
                        $endOfDay = $current->copy()->setTimeFromTimeString($wh->end_time);

                        $slotStart = $startOfDay->copy();

                        while ($slotStart->copy()->addMinutes($slotInterval)->lte($endOfDay)) {
                            $slotEnd = $slotStart->copy()->addMinutes($slotInterval);

                            // Не создаём дубликаты
                            $exists = Slot::where('staff_id', $staff->id)
                                ->where('start_time', $slotStart->toDateTimeString())
                                ->where('end_time', $slotEnd->toDateTimeString())
                                ->exists();

                            if (! $exists) {
                                Slot::create([
                                    'staff_id' => $staff->id,
                                    'service_id' => null,
                                    'start_time' => $slotStart->toDateTimeString(),
                                    'end_time' => $slotEnd->toDateTimeString(),
                                    'status' => 1,
                                    'user_id' => null,
                                ]);

                                $totalSlots++;
                            }

                            $slotStart = $slotEnd;
                        }
                    }

                    $current->addDay();
                }
            }
        });

        return $totalSlots;
    }

    /**
     * Парсит INTERVAL из формата "HH:MM:SS" в минуты.
     */
    protected function parseInterval(string $interval): int
    {
        [$hours, $minutes] = explode(':', $interval);

        return (int) $hours * 60 + (int) $minutes;
    }
}
