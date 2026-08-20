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

        // Inventory Management (Admin)
        Route::get('/inventory', [\App\Http\Controllers\Admin\InventoryController::class, 'index'])
            ->name('inventory.index');
        Route::get('/inventory/adjust', [\App\Http\Controllers\Admin\InventoryController::class, 'adjustForm'])
            ->name('inventory.adjust');
        Route::post('/inventory/adjust', [\App\Http\Controllers\Admin\InventoryController::class, 'storeAdjustment'])
            ->name('inventory.store_adjustment');
        Route::get('/inventory/movements', [\App\Http\Controllers\Admin\InventoryController::class, 'movements'])
            ->name('inventory.movements');
        Route::get('/inventory/reservations', [\App\Http\Controllers\Admin\InventoryController::class, 'reservations'])
            ->name('inventory.reservations');

        // Review Moderation (Admin)
        Route::get('/reviews', [\App\Http\Controllers\Admin\ReviewModerationController::class, 'index'])
            ->name('reviews.index');
        Route::post('/reviews/{review}/approve', [\App\Http\Controllers\Admin\ReviewModerationController::class, 'approve'])
            ->name('reviews.approve');
        Route::post('/reviews/{review}/reject', [\App\Http\Controllers\Admin\ReviewModerationController::class, 'reject'])
            ->name('reviews.reject');
        Route::post('/reviews/bulk', [\App\Http\Controllers\Admin\ReviewModerationController::class, 'bulkModerate'])
            ->name('reviews.bulk');

        // Product Management (Admin)
        Route::get('/products', [\App\Http\Controllers\Admin\ProductController::class, 'index'])
            ->name('products.index');
        Route::get('/products/create', [\App\Http\Controllers\Admin\ProductController::class, 'create'])
            ->name('products.create');
        Route::post('/products', [\App\Http\Controllers\Admin\ProductController::class, 'store'])
            ->name('products.store');
        Route::get('/products/{product}/edit', [\App\Http\Controllers\Admin\ProductController::class, 'edit'])
            ->name('products.edit');
        Route::put('/products/{product}', [\App\Http\Controllers\Admin\ProductController::class, 'update'])
            ->name('products.update');
        Route::delete('/products/{product}', [\App\Http\Controllers\Admin\ProductController::class, 'destroy'])
            ->name('products.destroy');
        Route::post('/products/{product}/restore', [\App\Http\Controllers\Admin\ProductController::class, 'restore'])
            ->name('products.restore');
        Route::delete('/products/{product}/force-delete', [\App\Http\Controllers\Admin\ProductController::class, 'forceDelete'])
            ->name('products.force_delete');
        Route::post('/products/bulk-action', [\App\Http\Controllers\Admin\ProductController::class, 'bulkAction'])
            ->name('products.bulk_action');
        Route::post('/products/{product}/stock-adjust', [\App\Http\Controllers\Admin\ProductController::class, 'quickAdjustStock'])
            ->name('products.stock_adjust');
        Route::get('/products/{product}/preview', [\App\Http\Controllers\Admin\ProductController::class, 'preview'])
            ->name('products.preview');

        // Product Image Management (Admin)
        Route::post('/products/{product}/images', [\App\Http\Controllers\Admin\ProductImageController::class, 'store'])
            ->name('products.images.store');
        Route::post('/products/{product}/images/{image}/primary', [\App\Http\Controllers\Admin\ProductImageController::class, 'setPrimary'])
            ->name('products.images.primary');
        Route::post('/products/{product}/images/reorder', [\App\Http\Controllers\Admin\ProductImageController::class, 'reorder'])
            ->name('products.images.reorder');
        Route::delete('/products/images/{image}', [\App\Http\Controllers\Admin\ProductImageController::class, 'destroy'])
            ->name('products.images.destroy');

        Route::get('/categories', fn () => redirect()->route('admin.dashboard'))
            ->name('categories.index');
        Route::get('/categories/create', fn () => redirect()->route('admin.dashboard'))
            ->name('categories.create');

        Route::get('/brands', fn () => redirect()->route('admin.dashboard'))
            ->name('brands.index');
        Route::get('/brands/create', fn () => redirect()->route('admin.dashboard'))
            ->name('brands.create');

        // Customer Orders (Admin)
        Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])
            ->name('orders.index');
        Route::post('/orders/bulk-update', [\App\Http\Controllers\Admin\OrderController::class, 'bulkUpdate'])
            ->name('orders.bulk_update');
        Route::get('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])
            ->name('orders.show');
        Route::post('/orders/{id}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])
            ->name('orders.update_status');
        Route::post('/orders/{id}/tracking', [\App\Http\Controllers\Admin\OrderController::class, 'updateTracking'])
            ->name('orders.update_tracking');

        // Admin Payment Management
        Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])
            ->name('payments.index');
        Route::get('/payments/{id}', [\App\Http\Controllers\Admin\PaymentController::class, 'show'])
            ->name('payments.show');
        Route::post('/payments/{id}/refund', [\App\Http\Controllers\Admin\PaymentController::class, 'refund'])
            ->name('payments.refund');
    });
