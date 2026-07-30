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
            $services = $this->serviceRepository->getAllByStaff((int) $staffId);
        } else {
            $services = $this->serviceRepository->getAll();
        }

        $services->each(fn ($s) => $s->append('level_label'));

        return response()->json($services);
    }
}
