<?php
// app/Providers/MenuServiceProvider.php
namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Services\MenuService;

class MenuServiceProvider extends ServiceProvider
{
    public function boot(MenuService $menuService): void
    {
        // '*' berarti composer ini berlaku untuk semua view
        // Anda bisa ganti dengan view spesifik, misal 'layouts.sidebar'
        View::composer('*', function ($view) use ($menuService) {
            $view->with('menuItems', $menuService->getMenuItems());
        });
    }
}
