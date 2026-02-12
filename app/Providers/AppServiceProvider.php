<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domain\Inventory\Repositories\StockBatchRepository;
use App\Infrastructure\Persistence\EloquentStockBatchRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            StockBatchRepository::class,
            EloquentStockBatchRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
