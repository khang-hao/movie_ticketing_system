<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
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
Route::get('booking/seat', [BookingController::class, 'seat'])->name('booking.seat');

Route::resource('booking', App\Http\Controllers\BookingController::class);

require __DIR__ . '/auth.php';
