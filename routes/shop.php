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
Route::get('/', [\App\Http\Controllers\Shop\HomeController::class, 'index'])->name('home');

// Product listing / detail
Route::get('/shop', [\App\Http\Controllers\Shop\ShopController::class, 'index'])
    ->name('shop.products.index');

Route::get('/search/autocomplete', [\App\Http\Controllers\Shop\ShopController::class, 'autocomplete'])
    ->name('shop.search.autocomplete');

Route::get('/sitemap.xml', [\App\Http\Controllers\Shop\ShopController::class, 'sitemap'])
    ->name('shop.sitemap');

Route::get('/robots.txt', [\App\Http\Controllers\Shop\ShopController::class, 'robots'])
    ->name('shop.robots');

Route::get('/product/{slug}', [\App\Http\Controllers\Shop\ProductController::class, 'show'])
    ->name('shop.products.show');

Route::get('/products/{product}/reviews', [\App\Http\Controllers\Shop\ReviewController::class, 'index'])
    ->name('shop.reviews.index');

// Cart (accessible to guests and customers)
Route::get('/cart', [\App\Http\Controllers\Shop\CartController::class, 'index'])
    ->name('shop.cart.index');
Route::post('/cart/add', [\App\Http\Controllers\Shop\CartController::class, 'store'])
    ->name('shop.cart.store');
Route::post('/cart/update/{id}', [\App\Http\Controllers\Shop\CartController::class, 'update'])
    ->name('shop.cart.update');
Route::post('/cart/remove/{id}', [\App\Http\Controllers\Shop\CartController::class, 'destroy'])
    ->name('shop.cart.destroy');

// Auth-required shop routes (verified active customers)
Route::middleware(['auth', 'verified', 'customer', 'user.active'])->group(function (): void {
    // Reviews Management
    Route::post('/products/{product}/reviews', [\App\Http\Controllers\Shop\ReviewController::class, 'store'])
        ->name('shop.reviews.store');
    Route::put('/reviews/{review}', [\App\Http\Controllers\Shop\ReviewController::class, 'update'])
        ->name('shop.reviews.update');
    Route::delete('/reviews/{review}', [\App\Http\Controllers\Shop\ReviewController::class, 'destroy'])
        ->name('shop.reviews.destroy');
    Route::post('/reviews/{review}/vote', [\App\Http\Controllers\Shop\ReviewController::class, 'vote'])
        ->name('shop.reviews.vote');
    Route::post('/reviews/{review}/report', [\App\Http\Controllers\Shop\ReviewController::class, 'report'])
        ->name('shop.reviews.report');
    // Wishlist
    Route::get('/wishlist', [\App\Http\Controllers\Shop\WishlistController::class, 'index'])
        ->name('shop.wishlist.index');
    Route::post('/wishlist/add', [\App\Http\Controllers\Shop\WishlistController::class, 'store'])
        ->name('shop.wishlist.store');
    Route::post('/wishlist/remove/{id}', [\App\Http\Controllers\Shop\WishlistController::class, 'destroy'])
        ->name('shop.wishlist.destroy');

    // Address
    Route::post('/addresses', [\App\Http\Controllers\User\AddressController::class, 'store'])
        ->name('shop.addresses.store');
    Route::post('/addresses/{id}/delete', [\App\Http\Controllers\User\AddressController::class, 'destroy'])
        ->name('shop.addresses.destroy');

    // Checkout & Orders
    Route::get('/checkout', [\App\Http\Controllers\Shop\OrderController::class, 'checkout'])
        ->name('shop.checkout');
    Route::post('/checkout/place', [\App\Http\Controllers\Shop\OrderController::class, 'placeOrder'])
        ->name('shop.checkout.place');
    Route::get('/orders', [\App\Http\Controllers\Shop\OrderController::class, 'index'])
        ->name('shop.orders.index');
    Route::get('/orders/{id}', [\App\Http\Controllers\Shop\OrderController::class, 'show'])
        ->name('shop.orders.show');
    Route::get('/orders/{id}/invoice', [\App\Http\Controllers\Shop\OrderController::class, 'invoice'])
        ->name('shop.orders.invoice');
    Route::post('/orders/{id}/cancel', [\App\Http\Controllers\Shop\OrderController::class, 'cancel'])
        ->name('shop.orders.cancel');
    Route::post('/orders/{id}/buy-again', [\App\Http\Controllers\Shop\OrderController::class, 'buyAgain'])
        ->name('shop.orders.buy_again');

    // Online Payments (Shopify-like mock)
    Route::get('/payments/{order_id}/checkout', [\App\Http\Controllers\Shop\PaymentController::class, 'pay'])
        ->name('shop.payments.pay');
    Route::post('/payments/{payment_id}/mock/success', [\App\Http\Controllers\Shop\PaymentController::class, 'mockSuccess'])
        ->name('shop.payments.mock.success');
    Route::post('/payments/{payment_id}/mock/fail', [\App\Http\Controllers\Shop\PaymentController::class, 'mockFail'])
        ->name('shop.payments.mock.fail');
    Route::post('/payments/{payment_id}/mock/cancel', [\App\Http\Controllers\Shop\PaymentController::class, 'mockCancel'])
        ->name('shop.payments.mock.cancel');
    Route::post('/payments/{payment_id}/retry', [\App\Http\Controllers\Shop\PaymentController::class, 'retry'])
        ->name('shop.payments.retry');
    Route::get('/payments/history', [\App\Http\Controllers\Shop\PaymentController::class, 'history'])
        ->name('shop.payments.history');

    // Profile Fallbacks
    Route::get('/profile', fn () => redirect()->route('dashboard'))
        ->name('shop.profile.index');
    Route::post('/profile/update', [\App\Http\Controllers\User\ProfileController::class, 'updateProfile'])
        ->name('shop.profile.update');
    Route::post('/profile/password', [\App\Http\Controllers\User\ProfileController::class, 'updatePassword'])
        ->name('shop.profile.password');
    Route::post('/profile/logout-others', [\App\Http\Controllers\User\ProfileController::class, 'logoutOtherDevices'])
        ->name('shop.profile.logout_others');
    Route::post('/profile/delete', [\App\Http\Controllers\User\ProfileController::class, 'deleteAccount'])
        ->name('shop.profile.delete');
});
