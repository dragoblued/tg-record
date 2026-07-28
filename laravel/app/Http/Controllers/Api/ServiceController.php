<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\ServiceRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ServiceController extends Controller
{
    public function __construct(
        private ServiceRepository $serviceRepository,
    ) {}

    /**
     * GET /api/services
     * Получить все услуги или услуги конкретного специалиста.
     */
    public function index(Request $request): JsonResponse
    {
        $staffId = $request->query('staff_id');

        if ($staffId) {
            $services = $this->serviceRepository->getServicesByStaff((int) $staffId);
        } else {
            $services = $this->serviceRepository->getAll();
        }

        $services->each->append('level_label');

        return response()->json($services);
    }

    /**
     * GET /api/slots
     * Получить свободные слоты для услуги и даты.
     * Если указан staff_id — слоты конкретного специалиста, иначе — все свободные.
     */
    public function slots(Request $request): JsonResponse
    {
        $request->validate([
            'staff_id' => 'nullable|integer',
            'service_id' => 'required|integer',
            'date' => 'required|date_format:Y-m-d',
        ]);

        $staffId = $request->input('staff_id');
        $serviceId = (int) $request->input('service_id');
        $date = Carbon::parse($request->input('date'));

        if ($staffId) {
            $slots = $this->serviceRepository->getAvailableSlots(
                (int) $staffId,
                $serviceId,
                $date,
            );
        } else {
            $slots = $this->serviceRepository->getAvailableSlotsAllStaff(
                $serviceId,
                $date,
            );
        }

        return response()->json($slots);
    }
}
