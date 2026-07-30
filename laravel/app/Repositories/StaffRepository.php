<?php

namespace App\Repositories;

use App\Models\Staff;
use Illuminate\Support\Collection;

class StaffRepository
{
    /**
     * Получить специалистов, которые могут оказать данную услугу.
     */
    public function getForService(int $serviceId): Collection
    {
        return Staff::query()
            ->select('staff.*')
            ->join('staff_services', 'staff.id', '=', 'staff_services.staff_id')
            ->where('staff_services.service_id', $serviceId)
            ->get();
    }

    /**
     * Получить всех специалистов.
     */
    public function getAll(): Collection
    {
        return Staff::query()->get();
    }
}
