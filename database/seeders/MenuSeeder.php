<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // MAIN - DASHBOARD
        $dashboard = Menu::updateOrCreate([
            'name' => 'Dashboard',
            'url' => '#',
            'icon' => 'dashboard',
            'order' => 1
        ]);
        Menu::updateOrCreate(
            ['name' => 'E-Commerce', 'parent_id' => $dashboard->id],
            [
                'url' => '/dashboard/ecommerce',
                'order' => 1,
                'permission_name' => 'view-dashboard-ecommerce'
            ]
        );
        Menu::updateOrCreate(
            ['name' => 'CRM', 'parent_id' => $dashboard->id],
            [
                'url' => '/dashboard/crm',
                'order' => 2,
                'permission_name' => 'view-dashboard-crm'
            ]
        );

        // APPS
        Menu::updateOrCreate(
            ['name' => 'To Do List'],
            [
                'url' => '/apps/todo',
                'icon' => 'ballot',
                'order' => 2,
                'permission_name' => 'view-apps-todo'
            ]
        );
        Menu::updateOrCreate(
            ['name' => 'Calendar'],
            [
                'url' => '/apps/calendar',
                'icon' => 'calendar_today',
                'order' => 3,
                'permission_name' => 'view-apps-calendar'
            ]
        );

        // E-COMMERCE
        $ecommerce = Menu::updateOrCreate([
            'name' => 'E-Commerce',
            'url' => '#',
            'icon' => 'shopping_cart',
            'order' => 4,
            'permission_name' => 'view-ecommerce-products'
        ]);
        Menu::updateOrCreate(
            ['name' => 'Produk', 'parent_id' => $ecommerce->id],
            [
                'url' => '/products',
                'order' => 1,
                'permission_name' => 'view-ecommerce-products'
            ]
        );
         Menu::updateOrCreate(
            ['name' => 'Kategori', 'parent_id' => $ecommerce->id],
            [
                'url' => '/categories',
                'order' => 2,
                'permission_name' => 'view-ecommerce-categories'
            ]
        );
        Menu::updateOrCreate(
            ['name' => 'Pesanan', 'parent_id' => $ecommerce->id],
            [
                'url' => '/ecommerce/orders',
                'order' => 3,
                'permission_name' => 'view-ecommerce-orders'
            ]
        );
        Menu::updateOrCreate(
            ['name' => 'Pelanggan', 'parent_id' => $ecommerce->id],
            [
                'url' => '/ecommerce/customers',
                'order' => 4,
                'permission_name' => 'view-ecommerce-customers'
            ]
        );

        // ... (di dalam method run() di MenuSeeder.php)

        // MANAJEMEN PROYEK
        $projectManagement = Menu::updateOrCreate([
            'name' => 'Manajemen Proyek',
            'url' => '#',
            'icon' => 'description',
            'order' => 5,
            'permission_name' => 'view-projects'
        ]);
        Menu::updateOrCreate(
            ['name' => 'Daftar Proyek', 'parent_id' => $projectManagement->id],
            [
                'url' => '/projects',
                'order' => 1,
                'permission_name' => 'view-projects'
            ]
        );

        // Manajemen Produk
        $productMenu = Menu::updateOrCreate([
            'name' => 'Manajemen Produk',
            'url' => '#',
            'icon' => 'inventory_2',
            'order' => 6,
            'permission_name' => 'view-products'
        ]);

        // Sub-menu 1: Daftar Produk
        Menu::updateOrCreate(
            ['name' => 'Daftar Produk', 'parent_id' => $productMenu->id], // Nama yang benar
            [
                'url' => '/products',
                'order' => 1,
                'permission_name' => 'view-products'
            ]
        );

        // Sub-menu 2: Kategori Produk
        Menu::updateOrCreate(
            ['name' => 'Kategori Produk', 'parent_id' => $productMenu->id], // Nama yang benar
            [
                'url' => '/product-categories', // URL yang lebih sederhana
                'order' => 2,
                'permission_name' => 'view-products-categories' // Izin baru
            ]
        );

        // MANAJEMEN PENGGUNA
        $userManagement = Menu::updateOrCreate([
            'name' => 'Manajemen Pengguna',
            'url' => '#',
            'icon' => 'group',
            'order' => 7,
            'permission_name' => 'view-users' // Izin untuk melihat menu induk
        ]);
        Menu::updateOrCreate(
            ['name' => 'Pengguna', 'parent_id' => $userManagement->id],
            [
                'url' => '/users',
                'order' => 1,
                'permission_name' => 'view-users'
            ]
        );
        Menu::updateOrCreate(
            ['name' => 'Peran', 'parent_id' => $userManagement->id],
            [
                'url' => '/roles',
                'order' => 2,
                'permission_name' => 'view-roles'
            ]
        );
    }
}