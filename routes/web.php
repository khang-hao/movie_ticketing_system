<?php

use App\Http\Controllers\Admin\MovieController as AdminMovieController;
use App\Http\Controllers\Admin\ShowController as AdminShowController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\HallController as AdminHallController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DiscountController;
use App\Http\Controllers\RewardClaimController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PointController;
use App\Http\Controllers\PointTransactionController;
use Illuminate\Support\Facades\Route;

use App\Models\Point;
use App\Models\DiscountCode;

Route::middleware('restrict-admin')->group(function () {
    //public
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
    Route::get('/movies/{id}', [MovieController::class, 'show'])->name('movies.show');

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

        Route::get('points/transactions', [PointTransactionController::class, 'edit'])->name('points.transactions');
    });
});

//admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin')
    ->group(function () {
        // Admin Dashboard
        // Route::view('/', 'admin.dashboard')->name('.dashboard');
        Route::get('/', [DashboardController::class, 'index'])->name('.dashboard');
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
                Route::get('/create', [AdminBookingController::class, 'create'])->name('.create');
                Route::post('/', [AdminBookingController::class, 'store'])->name('.store');
                Route::get('/{id}', [AdminBookingController::class, 'show'])->name('.detail');
                Route::get('/seat/{show}', [AdminBookingController::class, 'seat'])->name('.seat');
            });

        // Halls
        Route::prefix('halls')
            ->name('.halls')
            ->group(function () {
                Route::get('', [AdminHallController::class, 'index'])->name('');
                Route::get('/create', [AdminHallController::class, 'create'])->name('.create');
                Route::post('/', [AdminHallController::class, 'store'])->name('.store');
                Route::get('/{id}', [AdminHallController::class, 'show'])->name('.detail');
                Route::get('halls/{id}/edit', [AdminHallController::class, 'edit'])->name('.edit');
                Route::put('halls/{id}', [AdminHallController::class, 'update'])->name('.update');
                Route::delete('/{id}', [AdminHallController::class, 'destroy'])->name('.destroy');
            });


        Route::prefix('discounts')->name('.discounts')->group(function () {
            Route::get('/',               [DiscountController::class, 'index'])->name('');
            Route::get('/create',         [DiscountController::class, 'create'])->name('.create');
            Route::post('/',              [DiscountController::class, 'store'])->name('.store');
            Route::get('/{discount}',     [DiscountController::class, 'show'])->name('.show');
            Route::get('/{discount}/edit', [DiscountController::class, 'edit'])->name('.edit');
            Route::put('/{discount}',     [DiscountController::class, 'update'])->name('.update');
            Route::delete('/{discount}',  [DiscountController::class, 'destroy'])->name('.destroy');
        });
    });

// ---------------- Rewards (user) ----------------
Route::get('/rewards/catalog', [RewardClaimController::class, 'catalog'])
    ->name('rewards.catalog');

// Claim MUST require auth (and optional 'verified' if you want)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/rewards/claim/{discount}', [RewardClaimController::class, 'claim'])
        ->name('rewards.claim');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/rewards/mine', [\App\Http\Controllers\RewardClaimController::class, 'mine'])
        ->name('rewards.mine');
});


require __DIR__ . '/auth.php';
