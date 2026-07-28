<?php

namespace App\Repositories;

use App\Models\Service;
use App\Models\Slot;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ServiceRepository
{
    /**
     * Получить страницу услуг с пагинацией.
     *
     * @return array{items: Collection, hasMore: bool}
     */
    public function getPaginated(int $offset, int $limit): array
    {
        $items = Service::query()
            ->offset($offset)
            ->limit($limit)
            ->get();

        $hasMore = Service::query()
            ->offset($offset + $limit)
            ->limit(1)
            ->exists();

        return ['items' => $items, 'hasMore' => $hasMore];
    }

    /**
     * Получить всех специалистов.
     */
    public function getAllStaff(): Collection
    {
        return Staff::query()->get();
    }

    /**
     * Получить специалистов, которые могут оказать данную услугу.
     */
    public function getStaffForService(int $serviceId): Collection
    {
        return Staff::query()
            ->select('staff.*')
            ->join('staff_services', 'staff.id', '=', 'staff_services.staff_id')
            ->where('staff_services.service_id', $serviceId)
            ->get();
    }

    /**
     * Получить все услуги.
     */
    public function getAll(): Collection
    {
        return Service::query()->get();
    }

    /**
     * Получить услуги, которые может оказывать данный специалист.
     */
    public function getServicesByStaff(int $staffId): Collection
    {
        return Service::query()
            ->select('services.*')
            ->join('staff_services', 'services.id', '=', 'staff_services.service_id')
            ->where('staff_services.staff_id', $staffId)
            ->get();
    }

    /**
     * Получить свободные слоты для специалиста и услуги на дату.
     * Слоты могут быть универсальными (service_id = null) или привязанными к услуге.
     */
    public function getAvailableSlots(int $staffId, int $serviceId, $date): Collection
    {
        $startOfDay = $date->copy()->startOfDay();
        $endOfDay = $date->copy()->endOfDay();

        return Slot::query()
            ->where('staff_id', $staffId)
            ->whereNull('user_id')
            ->where(function ($q) use ($serviceId) {
                $q->whereNull('service_id')
                  ->orWhere('service_id', $serviceId);
            })
            ->whereBetween('start_time', [$startOfDay, $endOfDay])
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Получить свободные слоты всех специалистов для услуги на дату.
     */
    public function getAvailableSlotsAllStaff(int $serviceId, $date): Collection
    {
        $startOfDay = $date->copy()->startOfDay();
        $endOfDay = $date->copy()->endOfDay();

        return Slot::query()
            ->whereNull('user_id')
            ->where(function ($q) use ($serviceId) {
                $q->whereNull('service_id')
                  ->orWhere('service_id', $serviceId);
            })
            ->whereBetween('start_time', [$startOfDay, $endOfDay])
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Забронировать слот для пользователя.
     *
     * @return array|null Данные бронирования или null если слот занят
     */
    public function createBooking(?int $staffId, int $serviceId, int $slotId, string $date, User $user): ?array
    {
        return DB::transaction(function () use ($staffId, $serviceId, $slotId, $date, $user) {
            $query = Slot::where('id', $slotId)->whereNull('user_id');

            if ($staffId) {
                $query->where('staff_id', $staffId);
            }

            $slot = $query->first();

            if (!$slot) {
                return null;
            }

            $slot->update([
                'user_id' => $user->id,
                'service_id' => $serviceId,
            ]);

            // Загрузим связанные данные для подтверждения
            $service = Service::find($serviceId);
            $staff = $staffId ? Staff::find($staffId) : null;

            return [
                'service_name' => $service?->name ?? 'Услуга #' . $serviceId,
                'staff_name' => $staff?->name,
                'date' => $date,
                'time' => $slot->start_time ? \Carbon\Carbon::parse($slot->start_time)->format('H:i') : '',
            ];
        });
    }
}
