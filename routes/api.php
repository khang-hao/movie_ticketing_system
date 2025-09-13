<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PointTransactionController;
use App\Http\Controllers\Api\PointController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\SeatController;

Route::post('/points/adjust', [PointController::class, 'adjust']);

Route::post('/bookings/{id}/change-seats', [BookingController::class, 'changeSeats']);
Route::post('/seats/change', [SeatController::class, 'change']);
