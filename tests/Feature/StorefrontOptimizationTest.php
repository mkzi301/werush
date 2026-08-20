<?php

declare(strict_types=1);

use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductVariant;
use App\Domains\Shop\Services\ProductService;
use App\Enums\ProductStatus;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('autocomplete json endpoint returns matching active products', function () {
    $category = Category::create(['name' => 'Incense', 'slug' => 'incense', 'is_active' => true]);
    $brand = Brand::create(['name' => 'Aura Oud', 'slug' => 'aura-oud', 'is_active' => true]);
    
    $product = Product::create([
        'name'              => 'Amber Royalty Parfum',
        'slug'              => 'amber-royalty-parfum',
        'category_id'       => $category->id,
        'brand_id'          => $brand->id,
        'is_active'         => true,
        'status'            => ProductStatus::Active->value,
        'stock'             => 10,
        'sku'               => 'RO-AMB-100',
        'short_description' => 'Royal Amber fragrance.',
        'base_price'        => 5000,
        'gender'            => 'unisex',
        'longevity'         => '8 hours',
        'fragrance_notes'   => 'amber, musk, rosewood',
        'ingredients'       => 'Alcohol, water',
    ]);

    ProductVariant::create([
        'product_id'      => $product->id,
        'name'            => '100ml',
        'sku'             => 'RO-AMB-100-V1',
        'price'           => 5000,
        'available_stock' => 10,
    ]);

    $response = $this->getJson(route('shop.search.autocomplete', ['query' => 'Amber']));

    $response->assertStatus(200)
        ->assertJsonFragment([
            'name'  => 'Amber Royalty Parfum',
            'brand' => 'Aura Oud',
        ]);
});

test('viewing a product adds its ID to the session recently viewed queue', function () {
    $category = Category::create(['name' => 'Incense', 'slug' => 'incense', 'is_active' => true]);
    $brand = Brand::create(['name' => 'Aura Oud', 'slug' => 'aura-oud', 'is_active' => true]);

    $product = Product::create([
        'name'              => 'Amber Royalty',
        'slug'              => 'amber-royalty',
        'category_id'       => $category->id,
        'brand_id'          => $brand->id,
        'is_active'         => true,
        'status'            => ProductStatus::Active->value,
        'stock'             => 10,
        'sku'               => 'RO-AMB-101',
        'short_description' => 'Royal Amber fragrance.',
        'base_price'        => 5000,
        'gender'            => 'unisex',
        'longevity'         => '8 hours',
        'fragrance_notes'   => 'amber, musk, rosewood',
        'ingredients'       => 'Alcohol, water',
    ]);

    ProductVariant::create([
        'product_id'      => $product->id,
        'name'            => '100ml',
        'sku'             => 'RO-AMB-101-V1',
        'price'           => 5000,
        'available_stock' => 10,
    ]);

    // Session should start empty
    expect(session()->get('recently_viewed'))->toBeNull();

    // Visit detail page
    $response = $this->get(route('shop.products.show', 'amber-royalty'));

    $response->assertStatus(200);

    // Assert session queue contains product ID
    $recentlyViewed = session()->get('recently_viewed');
    expect($recentlyViewed)->toBeArray()
        ->and($recentlyViewed)->toContain($product->id);
});

test('shop catalogue filters products based on multi-select criteria', function () {
    $categoryA = Category::create(['name' => 'Floral', 'slug' => 'floral', 'is_active' => true]);
    $categoryB = Category::create(['name' => 'Woody', 'slug' => 'woody', 'is_active' => true]);
    $brand = Brand::create(['name' => 'Aura Oud', 'slug' => 'aura-oud', 'is_active' => true]);

    $prod1 = Product::create([
        'name'              => 'Floral Scent',
        'slug'              => 'floral-scent',
        'category_id'       => $categoryA->id,
        'brand_id'          => $brand->id,
        'is_active'         => true,
        'status'            => ProductStatus::Active->value,
        'base_price'        => 1500,
        'stock'             => 10,
        'sku'               => 'FL-SCT-001',
        'short_description' => 'Floral fragrance.',
        'gender'            => 'unisex',
        'longevity'         => '8 hours',
        'fragrance_notes'   => 'floral',
        'ingredients'       => 'Alcohol, water',
    ]);

    ProductVariant::create([
        'product_id'      => $prod1->id,
        'name'            => '100ml',
        'sku'             => 'FL-SCT-001-V1',
        'price'           => 1500,
        'available_stock' => 10,
    ]);

    $prod2 = Product::create([
        'name'              => 'Woody Scent',
        'slug'              => 'woody-scent',
        'category_id'       => $categoryB->id,
        'brand_id'          => $brand->id,
        'is_active'         => true,
        'status'            => ProductStatus::Active->value,
        'base_price'        => 3500,
        'stock'             => 10,
        'sku'               => 'WD-SCT-001',
        'short_description' => 'Woody fragrance.',
        'gender'            => 'unisex',
        'longevity'         => '8 hours',
        'fragrance_notes'   => 'woody',
        'ingredients'       => 'Alcohol, water',
    ]);

    ProductVariant::create([
        'product_id'      => $prod2->id,
        'name'            => '100ml',
        'sku'             => 'WD-SCT-001-V1',
        'price'           => 3500,
        'available_stock' => 10,
    ]);

    // Request floral category multi-select filter
    $response = $this->get(route('shop.products.index', [
        'category'  => ['floral'],
        'min_price' => 1000,
        'max_price' => 2000,
    ]));



    $response->assertStatus(200);
    $viewProducts = $response->viewData('products');
    expect($viewProducts->count())->toBe(1)
        ->and($viewProducts->first()->name)->toBe('Floral Scent');
});

test('sitemap xml endpoint returns valid xml document listing resources', function () {
    $category = Category::create(['name' => 'Amber Cat', 'slug' => 'amber-cat', 'is_active' => true]);
    $brand = Brand::create(['name' => 'Creed Brand', 'slug' => 'creed-brand', 'is_active' => true]);

    $product = Product::create([
        'name'              => 'Creed Aventus',
        'slug'              => 'creed-aventus',
        'category_id'       => $category->id,
        'brand_id'          => $brand->id,
        'is_active'         => true,
        'status'            => ProductStatus::Active->value,
        'stock'             => 10,
        'sku'               => 'CRD-AV-100',
        'short_description' => 'Creed fragrance.',
        'base_price'        => 12000,
        'gender'            => 'unisex',
        'longevity'         => '8 hours',
        'fragrance_notes'   => 'pineapple, birch',
        'ingredients'       => 'Alcohol, water',
    ]);

    ProductVariant::create([
        'product_id'      => $product->id,
        'name'            => '100ml',
        'sku'             => 'CRD-AV-100-V1',
        'price'           => 12000,
        'available_stock' => 10,
    ]);

    $response = $this->get(route('shop.sitemap'));

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'application/xml');
    
    // Assert sitemap contains references to home, categories, brands, and products
    $content = $response->getContent();
    expect($content)->toContain('/shop')
        ->toContain('category=amber-cat')
        ->toContain('brand=creed-brand')
        ->toContain('/product/creed-aventus');
});

test('product modification invalidates the homepage collections cache', function () {
    Cache::put('homepage_featured_products', ['dummy']);
    Cache::put('homepage_new_arrivals', ['dummy']);

    expect(Cache::has('homepage_featured_products'))->toBeTrue();

    // Trigger update on product service
    $category = Category::create(['name' => 'Incense', 'slug' => 'incense', 'is_active' => true]);
    $brand = Brand::create(['name' => 'Aura Oud', 'slug' => 'aura-oud', 'is_active' => true]);

    $product = Product::create([
        'name'              => 'Amber Royalty',
        'slug'              => 'amber-royalty',
        'category_id'       => $category->id,
        'brand_id'          => $brand->id,
        'is_active'         => true,
        'status'            => ProductStatus::Active->value,
        'stock'             => 10,
        'sku'               => 'RO-AMB-102',
        'short_description' => 'Royal Amber fragrance.',
        'base_price'        => 5000,
        'gender'            => 'unisex',
        'longevity'         => '8 hours',
        'fragrance_notes'   => 'amber, musk, rosewood',
        'ingredients'       => 'Alcohol, water',
    ]);

    $service = app(ProductService::class);
    
    $service->updateProduct($product, [
        'category_id'       => $category->id,
        'brand_id'          => $brand->id,
        'name'              => 'Updated Name Change',
        'sku'               => $product->sku,
        'stock'             => $product->stock,
        'short_description' => $product->short_description,
        'base_price'        => $product->base_price,
        'gender'            => $product->gender,
        'longevity'         => $product->longevity,
        'fragrance_notes'   => $product->fragrance_notes,
        'ingredients'       => $product->ingredients,
        'is_active'         => $product->is_active,
        'status'            => $product->status->value ?? $product->status,
    ]);

    // Cache should get cleared on modification
    expect(Cache::has('homepage_featured_products'))->toBeFalse()
        ->and(Cache::has('homepage_new_arrivals'))->toBeFalse();
});
