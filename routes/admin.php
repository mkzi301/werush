<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| All routes in this file are protected by the 'admin' middleware group
| which requires: auth, verified, admin role, and active user status.
|
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'admin', 'user.active'])
    ->group(function (): void {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Placeholder routes for Phase 1 navigation links
        // These will be implemented in Phase 2 (Admin CRUD)
        Route::get('/products', fn () => redirect()->route('admin.dashboard'))
            ->name('products.index');
        Route::get('/products/create', fn () => redirect()->route('admin.dashboard'))
            ->name('products.create');
        Route::get('/products/{id}/edit', fn () => redirect()->route('admin.dashboard'))
            ->name('products.edit');

        Route::get('/categories', fn () => redirect()->route('admin.dashboard'))
            ->name('categories.index');
        Route::get('/categories/create', fn () => redirect()->route('admin.dashboard'))
            ->name('categories.create');

        Route::get('/brands', fn () => redirect()->route('admin.dashboard'))
            ->name('brands.index');
        Route::get('/brands/create', fn () => redirect()->route('admin.dashboard'))
            ->name('brands.create');

        Route::get('/orders', fn () => redirect()->route('admin.dashboard'))
            ->name('orders.index');
    });
