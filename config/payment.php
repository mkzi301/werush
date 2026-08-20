<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Default Payment Gateway
    |--------------------------------------------------------------------------
    |
    | Define the active payment driver for WeRush storefront checkout.
    |
    */
    'default' => env('PAYMENT_GATEWAY', 'mock'),

    /*
    |--------------------------------------------------------------------------
    | Payment Gateways Configurations
    |--------------------------------------------------------------------------
    |
    */
    'gateways' => [
        'mock' => [
            'class'    => \App\Domains\Payments\Gateways\MockPaymentGateway::class,
            'verifier' => \App\Domains\Payments\Verifiers\MockWebhookVerifier::class,
        ],
        'razorpay' => [
            'class'          => \App\Domains\Payments\Gateways\RazorpayPaymentGateway::class,
            'verifier'       => \App\Domains\Payments\Verifiers\RazorpayWebhookVerifier::class,
            'key_id'         => env('RAZORPAY_KEY_ID'),
            'key_secret'     => env('RAZORPAY_KEY_SECRET'),
            'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
        ],
    ],
];
