<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domain\Inventory\Repositories\StockBatchRepository;
use App\Infrastructure\Persistence\EloquentStockBatchRepository;

class DomainServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(
            StockBatchRepository::class,
            EloquentStockBatchRepository::class
        );
    }
}
