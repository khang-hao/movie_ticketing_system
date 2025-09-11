<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\admin\PointController;
use App\Http\Controllers\PointTransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('products', App\Http\Controllers\ProductController::class);
Route::resource('movies', App\Http\Controllers\MovieController::class);
Route::resource('booking', App\Http\Controllers\BookingController::class);
Route::get('booking/seat', [BookingController::class, 'seat'])->name('booking.seat');

//admin part
Route::view('/admin', 'admin.dashboard')->name('admin.dashboard');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::prefix('points')->name('points')->group(function () {
        Route::get('/', [PointController::class, 'index'])->name('');
        Route::post('/adjust', [PointController::class, 'adjust'])->name('.adjust');

        Route::get('/transactions', [PointTransactionController::class, 'index'])->name('.transactions');
    });
    
});

require __DIR__ . '/auth.php';
