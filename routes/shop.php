<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Shop Routes
|--------------------------------------------------------------------------
|
| Storefront routes. Public routes are accessible to all visitors.
| Routes requiring authentication are guarded separately.
|
*/

// Home
Route::get('/', fn () => view('welcome'))->name('home');

// Product listing / detail (Phase 2)
Route::get('/products', fn () => redirect('/'))
    ->name('shop.products.index');

Route::get('/products/{slug}', fn () => redirect('/'))
    ->name('shop.products.show');

// Auth-required shop routes (Phase 3+)
Route::middleware(['auth', 'verified', 'user.active'])->group(function (): void {
    Route::get('/wishlist', fn () => redirect('/'))
        ->name('shop.wishlist.index');

    Route::get('/orders', fn () => redirect('/'))
        ->name('shop.orders.index');

    Route::get('/profile', fn () => redirect('/'))
        ->name('shop.profile.index');
});
