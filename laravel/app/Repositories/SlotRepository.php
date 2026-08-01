<?php

namespace App\Repositories;

use App\Models\Slot;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class SlotRepository
{
    /**
     * @return Collection<int, Slot>
     */
    public function getAvailableSlots(?int $staffId, int $serviceId, Carbon $date): Collection
    {
        return Slot::query()
            ->when($staffId, fn ($q) => $q->where('staff_id', $staffId))
            ->whereNull('user_id')
            ->where(fn ($q) => $q->whereNull('service_id')->orWhere('service_id', $serviceId))
            ->whereBetween('start_time', [$date->copy()->startOfDay(), $date->copy()->endOfDay()])
            ->orderBy('start_time')
            ->get();
    }

    public function update(int $slotId, array $data)
    {
        $slot = Slot::where('id', $slotId)->first();
        if ($slot) {
            $slot->update($data);
        }
        return $slot;
    }

    public function getSlotsByDate(string $time): Collection
    {
        return Slot::query()
            ->whereNotNull('user_id')
            ->whereDate('start_time', $time)
            ->with(['user', 'staff', 'service'])
            ->get();
    }
}
