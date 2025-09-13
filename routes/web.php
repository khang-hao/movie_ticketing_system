<?php

use App\Http\Controllers\Admin\MovieController as AdminMovieController;
use App\Http\Controllers\Admin\ShowController as AdminShowController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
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

        // Route::resource('movies', App\Http\Controllers\MovieController::class);

        Route::get('booking/seat', [BookingController::class, 'seat'])->name('booking.seat');
        Route::post('/booking/confirm', [BookingController::class, 'confirm'])->name('booking.confirm');

        Route::get('/booking/history', [BookingController::class, 'history'])->name('booking.history');
        Route::get('/booking/history/{id}', [BookingController::class, 'historyDetail'])->name('booking.history_detail');

        Route::resource('booking', App\Http\Controllers\BookingController::class);
    });
});

//admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin')
    ->group(function () {
        // Admin Dashboardw 
        Route::view('/', 'admin.dashboard')->name('.dashboard');
        // Movies
        Route::prefix('movies')
            ->name('.movies')
            ->group(function () {
                Route::get('', [AdminMovieController::class, 'index'])->name('');
                Route::get('/create', [AdminMovieController::class, 'create'])->name('.create');
                Route::post('/', [AdminMovieController::class, 'store'])->name('.store');
                Route::get('/{id}', [AdminMovieController::class, 'show'])->name('.detail');
                Route::get('/{id}/edit', [AdminMovieController::class, 'edit'])->name('.edit');
                Route::put('/{id}', [AdminMovieController::class, 'update'])->name('.update');
                Route::delete('/{id}', [AdminMovieController::class, 'destroy'])->name('.destroy');
            });

        // Shows
        Route::prefix('shows')
            ->name('.shows')
            ->group(function () {
                Route::get('', [AdminShowController::class, 'index'])->name('');
                Route::get('/create', [AdminShowController::class, 'create'])->name('.create');
                Route::post('/', [AdminShowController::class, 'store'])->name('.store');
                Route::get('/{id}', [AdminShowController::class, 'show'])->name('.detail');
                Route::get('/{id}/edit', [AdminShowController::class, 'edit'])->name('.edit');
                Route::put('/{id}', [AdminShowController::class, 'update'])->name('.update');
                Route::delete('/{id}', [AdminShowController::class, 'destroy'])->name('.destroy');
            });

        // Points
        Route::prefix('points')
            ->name('.points')
            ->group(function () {
                Route::get('/', [PointController::class, 'index'])->name('');
                Route::get('/transactions', [PointTransactionController::class, 'index'])->name('.transactions');
            });

        // Bookings
        Route::prefix('bookings')
            ->name('.bookings')
            ->group(function () {
                Route::get('/', [AdminBookingController::class, 'index'])->name('');
                Route::get('/{id}', [AdminBookingController::class, 'show'])->name('.detail');
            });
    });

require __DIR__ . '/auth.php';
