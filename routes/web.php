<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file is the routing entry point. It loads sub-route files by domain.
| Breeze auth routes are loaded automatically by the framework.
|
*/

require __DIR__ . '/shop.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/auth.php';

Route::post('/webhooks/payment', [\App\Http\Controllers\PaymentWebhookController::class, 'handle'])
    ->name('payments.webhook');
