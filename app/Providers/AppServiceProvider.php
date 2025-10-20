<?php

namespace App\Providers;

use App\Models\Task; // <-- TAMBAHKAN BARIS INI
use App\Observers\TaskObserver;
use App\Models\Product;
use App\Observers\ProductObserver;
use Illuminate\Support\ServiceProvider;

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
        Task::observe(TaskObserver::class);
        Product::observe(ProductObserver::class);
    }
}
