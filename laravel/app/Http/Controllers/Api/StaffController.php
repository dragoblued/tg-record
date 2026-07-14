<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\ServiceRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function __construct(
        private ServiceRepository $serviceRepository,
    ) {}

    /**
     * GET /api/staff
     * Получить всех специалистов или специалистов для конкретной услуги.
     */
    public function index(Request $request): JsonResponse
    {
        $serviceId = $request->query('service_id');

        if ($serviceId) {
            $staff = $this->serviceRepository->getStaffForService((int) $serviceId);
        } else {
            $staff = $this->serviceRepository->getAllStaff();
        }

        return response()->json($staff);
    }
}
