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

}
