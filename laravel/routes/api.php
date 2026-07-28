<?php

use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/services', [ServiceController::class, 'index']);
Route::get('/staff', [StaffController::class, 'index']);
Route::get('/slots', [ServiceController::class, 'slots']);
Route::post('/bookings', [BookingController::class, 'store']);