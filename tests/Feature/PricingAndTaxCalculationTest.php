<?php

declare(strict_types=1);

use App\Models\User;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductVariant;
use App\Domains\Shop\Services\PricingService;

beforeEach(function () {
    $this->category = Category::create(['name' => 'Fragrance', 'slug' => 'fragrance', 'is_active' => true]);
    $this->brand = Brand::create(['name' => 'WeRush', 'slug' => 'werush', 'is_active' => true]);
});

test('pricing service calculates tax correctly at different rates', function (float $taxRate, float $expectedTax) {
    $product = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Test perfume',
        'slug'        => 'test-perfume',
        'sku'         => 'TEST-PERFUME-SKU',
        'base_price'  => 1000.00,
        'stock'       => 10,
        'tax_rate'    => $taxRate,
    ]);

    $variant = ProductVariant::create([
        'product_id' => $product->id,
        'name'       => '100ml',
        'sku'        => 'TEST-V-SKU',
        'price'      => 1000.00,
        'stock'      => 10,
    ]);

    $pricingService = app(PricingService::class);
    $items = [['variant' => $variant, 'quantity' => 1]];
    
    $totals = $pricingService->calculateTotals($items);
    expect($totals['subtotal'])->toEqual(1000.00);
    expect($totals['tax'])->toEqual($expectedTax);
})->with([
    [18.00, 180.00],
    [12.00, 120.00],
    [0.00, 0.00],
]);

test('mixed products with different tax rates calculate combined tax correctly', function () {
    $p1 = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Perfume A',
        'slug'        => 'perfume-a',
        'sku'         => 'PERFUME-A',
        'base_price'  => 1000.00,
        'stock'       => 10,
        'tax_rate'    => 18.00,
    ]);
    $v1 = ProductVariant::create(['product_id' => $p1->id, 'name' => '100ml', 'sku' => 'V-A', 'price' => 1000.00, 'stock' => 10]);

    $p2 = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Perfume B',
        'slug'        => 'perfume-b',
        'sku'         => 'PERFUME-B',
        'base_price'  => 1000.00,
        'stock'       => 10,
        'tax_rate'    => 12.00,
    ]);
    $v2 = ProductVariant::create(['product_id' => $p2->id, 'name' => '100ml', 'sku' => 'V-B', 'price' => 1000.00, 'stock' => 10]);

    $pricingService = app(PricingService::class);
    $items = [
        ['variant' => $v1, 'quantity' => 1],
        ['variant' => $v2, 'quantity' => 1],
    ];

    $totals = $pricingService->calculateTotals($items);
    expect($totals['subtotal'])->toEqual(2000.00);
    expect($totals['tax'])->toEqual(300.00); // 180 + 120
});

test('shipping fee rules are applied correctly', function (float $price, float $expectedShipping) {
    $product = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Shipping perfume',
        'slug'        => 'shipping-perfume',
        'sku'         => 'SHIPPING-PERFUME-SKU',
        'base_price'  => $price,
        'stock'       => 10,
        'tax_rate'    => 0.00,
    ]);
    $variant = ProductVariant::create(['product_id' => $product->id, 'name' => '100ml', 'sku' => 'SH-V', 'price' => $price, 'stock' => 10]);

    $pricingService = app(PricingService::class);
    $items = [['variant' => $variant, 'quantity' => 1]];

    $totals = $pricingService->calculateTotals($items);
    expect($totals['subtotal'])->toEqual($price);
    expect($totals['shipping'])->toEqual($expectedShipping);
})->with([
    [4999.00, 250.00],
    [5000.00, 0.00],
    [6000.00, 0.00],
]);
