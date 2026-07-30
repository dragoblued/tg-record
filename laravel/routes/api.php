<?php

use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\StaffController;
use App\Http\Controllers\Api\SlotController;
use Illuminate\Support\Facades\Route;

Route::get('/services', [ServiceController::class, 'index']);
Route::get('/staff', [StaffController::class, 'index']);
Route::get('/slots', [SlotController::class, 'index']);
Route::post('/slots', [SlotController::class, 'store']);