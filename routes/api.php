<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PointTransactionController;
use App\Http\Controllers\Api\PointController;

Route::post('/points/adjust', [PointController::class, 'adjust']);
