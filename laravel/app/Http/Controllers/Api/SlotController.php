<?php

namespace App\Http\Controllers\Api;

use App\Dto\Slot\SlotIndexDto;
use App\Dto\Slot\SlotStoreDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Slot\IndexRequest;
use App\Http\Requests\Slot\StoreRequest;
use App\Models\User;
use App\Repositories\SlotRepository;
use App\Repositories\UserRepository;
use App\Services\SlotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SlotController extends Controller
{
    public function __construct(
        private SlotRepository $slotRepository,
        private UserRepository $userRepository,
        private SlotService $slotService,
    ) {}

    /**
     * GET /api/slots
     * Получить свободные слоты для услуги и даты.
     * Если указан staff_id — слоты конкретного специалиста, иначе — все свободные.
     */
    public function index(IndexRequest $request): JsonResponse
    {
        $dto = SlotIndexDto::fromRequest($request->validated());
        $slots = $this->slotRepository->getAvailableSlots(
            $dto->staffId,
            $dto->serviceId,
            $dto->date,
        );
        return response()->json($slots);
    }

    /**
     * POST /api/bookings
     * Забронировать слот. Пользователь определяется через X-Telegram-Init-Data.
     */
    public function store(StoreRequest $request): JsonResponse
    {
        $dto = SlotStoreDto::fromRequest($request->validated());

        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 401);
        }
        DB::beginTransaction();
        try {
            $booking = $this->slotService->store($dto, $user);
            DB::commit();
            return response()->json($booking);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    protected function resolveUser(Request $request): ?User
    {
        $initData = $request->header('X-Telegram-Init-Data');
        if (!$initData) {
            return null;
        }

        parse_str($initData, $parsed);
        if (!isset($parsed['user'])) {
            return null;
        }

        $user = json_decode($parsed['user'], true);
        if (!$user || !isset($user['id'])) {
            return null;
        }

        return $this->userRepository->findByTelegramId($user['id']);
    }
}