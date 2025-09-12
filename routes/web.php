<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PointController;
use App\Http\Controllers\PointTransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware('restrict-admin')->group(function () {
    //public
    Route::get('/', fn() => view('welcome'))->name('home');
    Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');

    //logined user
    Route::middleware(['auth', 'verified'])->group(function () {
        // Dashboard
        Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

        // Profile
        Route::prefix('profile')
            ->name('profile.')
            ->group(function () {
                Route::get('/', [ProfileController::class, 'edit'])->name('edit');
                Route::patch('/', [ProfileController::class, 'update'])->name('update');
                Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
            });

        Route::resource('movies', App\Http\Controllers\MovieController::class);

        Route::get('booking/seat', [BookingController::class, 'seat'])->name('booking.seat');
        Route::post('/booking/confirm', [BookingController::class, 'confirm'])->name('booking.confirm');
        Route::get('/booking/{booking}/ticket', [BookingController::class, 'ticket'])->name('booking.ticket');

        Route::resource('booking', App\Http\Controllers\BookingController::class);

    });
});

//admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin')
    ->group(function () {
        // Admin Dashboard
        Route::view('/', 'admin.dashboard')->name('.dashboard');

        // Points
        Route::prefix('points')
            ->name('.points')
            ->group(function () {
                Route::get('/', [PointController::class, 'index'])->name('');
                Route::get('/transactions', [PointTransactionController::class, 'index'])->name('.transactions');
            });
    });

require __DIR__ . '/auth.php';
