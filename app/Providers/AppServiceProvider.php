<?php

namespace App\Providers;

use App\Models\Point;
use App\Observers\PointObserver;
use App\Services\PointService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('point', function ($app) {
            return new PointService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Point::observe(PointObserver::class);
    }
}
