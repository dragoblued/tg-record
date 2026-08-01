<?php

namespace App\Services;

use App\Dto\Slot\SlotStoreDto;
use App\Enums\ButtonText;
use App\Enums\CallbackAction;
use App\Models\Slot;
use App\Models\Staff;
use App\Models\User;
use App\Models\WorkHours;
use App\Repositories\SlotRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SlotService
{
    public function __construct(
        private TelegramService $telegramService,
        private SlotRepository $slotRepository,
    )
    {
    }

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

    public function store(SlotStoreDto $dto, User $user)
    {
        $slot = $this->slotRepository->update($dto->slotId, [
            'user_id' => $user->id,
            'service_id' => $dto->serviceId,
            'status' => 1,
        ]);

        if (!$slot) {
            throw new \RuntimeException('Slot is already booked');
        }

        $booking = [
            'service_name' => $slot->service->name,
            'staff_name' => $slot->staff->name,
            'date' => Carbon::parse($slot->start_time)->format('d-m-Y'),
            'time' => Carbon::parse($slot->start_time)->format('H:i'),
        ];

        // Отправляем подтверждение в чат
        if ($user->chat_id) {
            $this->telegramService->sendMessage(
                $user->chat_id,
                "✅ Запись подтверждена!\n" .
                "Услуга: {$booking['service_name']}\n" .
                ($booking['staff_name'] ? "Специалист: {$booking['staff_name']}\n" : '') .
                "Дата: {$booking['date']}\n" .
                "Время: {$booking['time']}",
            );
        }

        return $booking;
    }

    public function completeSlot(Slot $slot)
    {
        $user = $slot->user;
        $startTime = \Illuminate\Support\Carbon::parse($slot->start_time)->format('H:i');
        $endTime = Carbon::parse($slot->end_time)->format('H:i');
        $serviceName = $slot->service?->name ?? 'Не указана';
        $staffName = $slot->staff?->name ?? 'Не указан';

        $slotText = "• {$serviceName}\n";
        $slotText .= "  Специалист: {$staffName}\n";
        $slotText .= "  Время: {$startTime} - {$endTime}\n\n";
        $slotText .= "Подтвердить эту запись?";

        $this->telegramService->sendWithKeyboard(
            $user->chat_id,
            $slotText,
            [
                [
                    [
                        'text' => ButtonText::SLOT_AGREE->value,
                        'callback_data' => CallbackAction::BOOKING_CONFIRM_YES->withId($slot->id),
                    ],
                    [
                        'text' => ButtonText::SLOT_DECLINE->value,
                        'callback_data' => CallbackAction::BOOKING_CONFIRM_NO->withId($slot->id),
                    ],
                ],
            ],
        );
    }
}
