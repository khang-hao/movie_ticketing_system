<?php

use App\Http\Controllers\api\DiscountController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PointController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\SeatController;
use App\Http\Controllers\Api\ShowTimeController;

Route::get('/points/{id}', [PointController::class, 'getUserPoint']);
Route::post('/points/adjust', [PointController::class, 'adjust']);
Route::get('/bookings/{id}', [BookingController::class, 'get']);
Route::get('/discounts/{id}', [DiscountController::class, 'get']);
Route::get('/showtimes/{id}', [ShowTimeController::class, 'get']);

Route::get('/seats/{booking}', [SeatController::class, 'getSeats']);
Route::post('/seats/change-seat', [SeatController::class, 'change']);
