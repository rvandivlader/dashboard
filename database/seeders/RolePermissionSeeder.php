<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cache-g roles dan permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Daftar lengkap semua izin untuk aplikasi
        $permissions = [
            // Dashboard (biasanya hanya view)
            'view-dashboard-ecommerce', 'view-dashboard-crm',

            // Apps
            'view-apps-todo', 'create-apps-todo', 'edit-apps-todo', 'delete-apps-todo',
            'view-apps-calendar', 'create-apps-calendar', 'edit-apps-calendar', 'delete-apps-calendar',
            'view-apps-chat',

            // E-Commerce
            'view-ecommerce-products', 'create-ecommerce-products', 'edit-ecommerce-products', 'delete-ecommerce-products',
            'view-ecommerce-categories', 'create-ecommerce-categories', 'edit-ecommerce-categories', 'delete-ecommerce-categories',
            'view-ecommerce-customers', 'create-ecommerce-customers', 'edit-ecommerce-customers', 'delete-ecommerce-customers',
            'view-ecommerce-orders', 'create-ecommerce-orders', 'edit-ecommerce-orders', 'delete-ecommerce-orders',

            // Manajemen Produk
            'view-products', 'create-products', 'edit-products', 'delete-products', 'adjust-stock-products',
            'view-products-categories', 'create-products-categories', 'edit-products-categories', 'delete-products-categories',

            // Manajemen Pengguna
            'view-users', 'create-users', 'edit-users', 'delete-users',
            'view-roles', 'create-roles', 'edit-roles', 'delete-roles',
            
            // Manajemen Proyek
            'view-projects', 'create-projects', 'edit-projects', 'delete-projects',

            // Settings (Pengaturan)
            'view-settings', 'edit-settings',
        ];

        // Buat semua permission dari array di atas
        foreach ($permissions as $permissionName) {
            Permission::updateOrCreate(['name' => $permissionName]);
        }

        // Buat Roles (Peran)
        // Super Admin akan bypass semua cek via Gate, jadi tidak perlu diberi permission di sini.
        Role::updateOrCreate(['name' => 'Super Admin']);

        // Role untuk Staff dengan izin spesifik
        $staffRole = Role::updateOrCreate(['name' => 'Staff']);
        $staffRole->syncPermissions([
            'view-dashboard-ecommerce',
            'view-apps-todo',
            'view-apps-calendar',
            'view-ecommerce-products',
            'view-ecommerce-customers',
            'view-ecommerce-orders',
            'view-projects',
        ]);

        // Role untuk Editor Konten
        $editorRole = Role::updateOrCreate(['name' => 'Editor']);
        $editorRole->syncPermissions([
            'view-dashboard-ecommerce',
            'view-ecommerce-products',
            'create-ecommerce-products',
            'edit-ecommerce-products',
            'view-ecommerce-categories',
            'create-ecommerce-categories',
            'edit-ecommerce-categories',
        ]);
    }
}