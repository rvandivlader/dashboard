<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat User Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'pekeyy@key.com',
            'password' => Hash::make('123456') // Ganti dengan password yang aman
        ]);
        $superAdmin->assignRole('Super Admin');

        // Buat User Staff
        $staffUser = User::create([
            'name' => 'Staff User',
            'email' => 'admin@key.com',
            'password' => Hash::make('123456')
        ]);
        $staffUser->assignRole('Staff');

        // Buat User Editor
        $editorUser = User::create([
            'name' => 'Editor User',
            'email' => 'editor@example.com',
            'password' => Hash::make('password')
        ]);
        $editorUser->assignRole('Editor');
    }
}