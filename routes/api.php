<?php

use App\Http\Controllers\api\DiscountController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PointController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\SeatController;

Route::get('/points/{id}', [PointController::class, 'get']);
Route::post('/points/adjust', [PointController::class, 'adjust']);
Route::get('/bookings/{id}', [BookingController::class, 'get']);
Route::get('/discounts/{id}', [DiscountController::class, 'get']);

Route::post('/bookings/{id}/change-seats', [BookingController::class, 'changeSeats']);
Route::post('/seats/change', [SeatController::class, 'change']);
