<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Urutan ini penting:
        // 1. Buat Roles dan Permissions terlebih dahulu.
        // 2. Buat Users dan berikan Role.
        // 3. Buat Menu yang terikat dengan Permissions.
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            MenuSeeder::class,
        ]);
    }
}