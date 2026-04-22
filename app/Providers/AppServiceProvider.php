<?php

namespace App\Providers;

use App\Domain\ProductCatalog\Models\Product;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::model('product', Product::class);
        Route::model('order', \App\Domain\OrderManagement\Models\Order::class);
    }
}
