<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\StaffRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function __construct(
        private StaffRepository $staffRepository,
    ) {}

    /**
     * GET /api/staff
     * Получить всех специалистов или специалистов для конкретной услуги.
     */
    public function index(Request $request): JsonResponse
    {
        $serviceId = $request->query('service_id');

        if ($serviceId) {
            $staff = $this->staffRepository->getForService((int) $serviceId);
        } else {
            $staff = $this->staffRepository->getAll();
        }

        return response()->json($staff);
    }
}
