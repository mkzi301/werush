<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Brand Information
    |--------------------------------------------------------------------------
    */
    'brand' => [
        'name'     => env('WERUSH_BRAND_NAME', 'WeRush'),
        'tagline'  => 'Luxury Fragrance House',
        'email'    => env('WERUSH_CONTACT_EMAIL', 'hello@werush.com'),
        'phone'    => env('WERUSH_PHONE', ''),
        'address'  => env('WERUSH_ADDRESS', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    */
    'currency' => [
        'code'     => 'INR',
        'symbol'   => '₹',
        'locale'   => 'en_IN',
        'decimals' => 2,
    ],

    /*
    |--------------------------------------------------------------------------
    | Shop Settings
    |--------------------------------------------------------------------------
    */
    'shop' => [
        'low_stock_threshold'  => (int) env('WERUSH_LOW_STOCK_THRESHOLD', 5),
        'max_cart_items'       => (int) env('WERUSH_MAX_CART_ITEMS', 20),
        'free_shipping_above'  => (float) env('WERUSH_FREE_SHIPPING_ABOVE', 2000.00),
        'flat_shipping_fee'    => (float) env('WERUSH_FLAT_SHIPPING_FEE', 99.00),
        'tax_rate'             => (float) env('WERUSH_TAX_RATE', 0.18),
        'tax_inclusive'        => (bool) env('WERUSH_TAX_INCLUSIVE', false),
        'products_per_page'    => (int) env('WERUSH_PRODUCTS_PER_PAGE', 12),
    ],

    /*
    |--------------------------------------------------------------------------
    | Orders
    |--------------------------------------------------------------------------
    */
    'orders' => [
        'number_prefix' => 'WR',
        'cod_enabled'   => (bool) env('WERUSH_COD_ENABLED', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | WhatsApp Configuration
    |--------------------------------------------------------------------------
    */
    'whatsapp' => [
        'order_number' => env('WHATSAPP_ORDER_NUMBER', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Media / Images
    |--------------------------------------------------------------------------
    */
    'media' => [
        'product_image_max_size_kb' => 2048,
        'allowed_image_types'       => ['image/jpeg', 'image/png', 'image/webp'],
        'product_image_disk'        => 'public',
        'product_image_path'        => 'products',
    ],

];
