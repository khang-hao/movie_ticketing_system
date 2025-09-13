<?php

namespace App\Providers;

use App\Models\Point;
use App\Observers\PointObserver;
use App\Services\PointService;
use Illuminate\Support\ServiceProvider;

// Add repository imports
use App\Repositories\Contracts\DiscountRepositoryInterface;
use App\Repositories\Contracts\UserVoucherRepositoryInterface;
use App\Repositories\Eloquent\EloquentDiscountRepository;
use App\Repositories\Eloquent\EloquentUserVoucherRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Existing singleton
        $this->app->singleton('point', function ($app) {
            return new PointService();
        });

        // Repository bindings
        $this->app->bind(DiscountRepositoryInterface::class, EloquentDiscountRepository::class);
        $this->app->bind(UserVoucherRepositoryInterface::class, EloquentUserVoucherRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Point::observe(PointObserver::class);
    }
}
