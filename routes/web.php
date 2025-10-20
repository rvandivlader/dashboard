<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCategoryController;
use Illuminate\Support\Facades\Route;

// Route untuk halaman utama, langsung arahkan ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route untuk Dashboard
// Hanya bisa diakses oleh user yang sudah login (auth) dan terverifikasi emailnya (verified)
Route::get('/dashboard', [DashboardController::class, 'ecommerce'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard'); // Kita beri nama 'dashboard' sebagai fallback

// Group route yang memerlukan autentikasi
Route::middleware('auth')->group(function () {
    // Route untuk Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // USER MANAGEMENT ROUTES
    Route::resource('users', UserController::class);

    // ROLE MANAGEMENT ROUTES
    Route::resource('roles', RoleController::class);

    // PROJECT MANAGEMENT ROUTE
    Route::resource('projects', ProjectController::class);
    Route::post('/projects/{project}/attachments', [ProjectController::class, 'addAttachments'])->name('projects.attachments.store');

    // PROJECT MANAGEMENT ROUTE
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/adjust-stock', [ProductController::class, 'adjustStock'])->name('products.adjustStock');
    Route::resource('product-categories', ProductCategoryController::class);

    // TASK ROUTES
    Route::post('/projects/{project}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // ===================================================================
    // == CONTOH ROUTE DENGAN PERMISSION
    // ===================================================================
    
    // Anda bisa membuat grup berdasarkan controller atau prefix URL
    Route::prefix('dashboard')->name('dashboard.')->group(function() {
        Route::get('/ecommerce', [DashboardController::class, 'ecommerce'])
            ->name('ecommerce')
            ->middleware('permission:view-dashboard-ecommerce');
        
        // Route::get('/crm', [CrmDashboardController::class, 'index'])
        //     ->name('crm')
        //     ->middleware('permission:view-dashboard-crm');
    });

    Route::prefix('ecommerce')->name('ecommerce.')->group(function() {
        // Route::get('/products', [ProductController::class, 'index'])
        //      ->name('products')
        //      ->middleware('permission:view-ecommerce-products');
    });

});

// Memuat route autentikasi bawaan dari Laravel Breeze (login, register, logout, dll.)
require __DIR__.'/auth.php';