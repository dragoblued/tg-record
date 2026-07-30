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
//    /**
//     * Получить страницу услуг с пагинацией.
//     *
//     * @return array{items: Collection, hasMore: bool}
//     */
//    public function getPaginated(int $offset, int $limit): array
//    {
//        $items = Service::query()
//            ->offset($offset)
//            ->limit($limit)
//            ->get();
//
//        $hasMore = Service::query()
//            ->offset($offset + $limit)
//            ->limit(1)
//            ->exists();
//
//        return ['items' => $items, 'hasMore' => $hasMore];
//    }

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
    public function getAllByStaff(int $staffId): Collection
    {
        return Service::query()
            ->select('services.*')
            ->join('staff_services as ss', 'services.id', '=', 'ss.service_id')
            ->where('ss.staff_id', $staffId)
            ->get();
    }
}
