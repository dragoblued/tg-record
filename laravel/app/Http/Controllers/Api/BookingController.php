<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\ServiceRepository;
use App\Repositories\UserRepository;
use App\Services\TelegramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(
        private ServiceRepository $serviceRepository,
        private UserRepository $userRepository,
        private TelegramService $telegramService,
    ) {}

    /**
     * POST /api/bookings
     * Забронировать слот. Пользователь определяется через X-Telegram-Init-Data.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'staff_id' => 'nullable|integer',
            'service_id' => 'required|integer',
            'slot_id' => 'required|integer',
            'date' => 'required|date_format:Y-m-d',
        ]);

        // Определяем пользователя через initData
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 401);
        }

        $staffId = $request->input('staff_id');
        $serviceId = (int) $request->input('service_id');
        $slotId = (int) $request->input('slot_id');
        $date = $request->input('date');

        $booking = $this->serviceRepository->createBooking(
            staffId: $staffId,
            serviceId: $serviceId,
            slotId: $slotId,
            date: $date,
            user: $user,
        );

        if (!$booking) {
            return response()->json(['error' => 'Slot is already booked'], 409);
        }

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

        return response()->json($booking);
    }

    /**
     * Определить пользователя из X-Telegram-Init-Data.
     */
    protected function resolveUser(Request $request): ?\App\Models\User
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
