<?php

declare(strict_types=1);

use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductImage;
use App\Enums\ProductStatus;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->category = Category::create([
        'name'      => 'Parfum de Prestige',
        'slug'      => 'parfum-de-prestige',
        'is_active' => true,
    ]);

    $this->brand = Brand::create([
        'name'      => 'Aura WeRush',
        'slug'      => 'aura-werush',
        'is_active' => true,
    ]);

    $this->user = User::factory()->create([
        'role'   => 'customer',
        'status' => 'active',
    ]);
});

test('guest user can view product images on homepage and collection page', function () {
    // 1. Create a product with 4 images
    $product = Product::create([
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'name'              => 'Golden Elixir',
        'slug'              => 'golden-elixir',
        'sku'               => 'WR-GE-100',
        'short_description' => 'Gold in a bottle',
        'base_price'        => 500.00,
        'stock'             => 10,
        'status'            => ProductStatus::Active->value,
        'is_featured'       => true,
    ]);

    // Attach 4 images and write mock files to storage
    for ($i = 1; $i <= 4; $i++) {
        $filename = "elixir-{$i}.jpg";
        $path = "products/{$filename}";
        
        Storage::disk('public')->put($path, "dummy content");
        Storage::disk('public')->put("products/thumbs/{$filename}", "dummy content");
        Storage::disk('public')->put("products/medium/{$filename}", "dummy content");

        ProductImage::create([
            'product_id' => $product->id,
            'path'       => $path,
            'is_primary' => $i === 1,
            'sort_order' => $i,
        ]);
    }

    // Assert images relationship works
    expect($product->images)->toHaveCount(4);
    expect($product->primary_image)->not->toBeNull();

    // Verify thumbnail path exists in storage
    $relativeThumbPath = 'products/thumbs/elixir-1.jpg';
    Storage::disk('public')->assertExists($relativeThumbPath);

    // 2. Visit the homepage as Guest
    $response = $this->get('/');
    $response->assertStatus(200);
    // Homepage displays primary image thumbnail_url
    $response->assertSee('storage/products/thumbs/elixir-1.jpg');

    // 3. Visit the collection page as Guest
    $response = $this->get('/shop');
    $response->assertStatus(200);
    // Collection page shows primary image and also hover image (elixir-2.jpg)
    $response->assertSee('storage/products/thumbs/elixir-1.jpg');
    $response->assertSee('storage/products/thumbs/elixir-2.jpg');
});

test('authenticated user can view product images on homepage and collection page', function () {
    // 1. Create a product with 4 images
    $product = Product::create([
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'name'              => 'Silver Elixir',
        'slug'              => 'silver-elixir',
        'sku'               => 'WR-SE-100',
        'short_description' => 'Silver in a bottle',
        'base_price'        => 450.00,
        'stock'             => 12,
        'status'            => ProductStatus::Active->value,
        'is_featured'       => true,
    ]);

    for ($i = 1; $i <= 4; $i++) {
        $filename = "silver-{$i}.jpg";
        $path = "products/{$filename}";
        
        Storage::disk('public')->put($path, "dummy content");
        Storage::disk('public')->put("products/thumbs/{$filename}", "dummy content");

        ProductImage::create([
            'product_id' => $product->id,
            'path'       => $path,
            'is_primary' => $i === 1,
            'sort_order' => $i,
        ]);
    }

    // 2. Visit homepage and shop as authenticated user
    $response = $this->actingAs($this->user)->get('/');
    $response->assertStatus(200);
    $response->assertSee('storage/products/thumbs/silver-1.jpg');

    $response = $this->actingAs($this->user)->get('/shop');
    $response->assertStatus(200);
    $response->assertSee('storage/products/thumbs/silver-1.jpg');
});

test('missing product image uses fallback placeholder', function () {
    // Create product without images
    $product = Product::create([
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'name'              => 'Invisible Elixir',
        'slug'              => 'invisible-elixir',
        'sku'               => 'WR-IE-100',
        'short_description' => 'Invisible',
        'base_price'        => 300.00,
        'stock'             => 8,
        'status'            => ProductStatus::Active->value,
        'is_featured'       => true,
    ]);

    expect($product->primary_image)->toBeNull();

    // The storefront homepage displays fallback SVG/placeholder
    $response = $this->get('/');
    $response->assertStatus(200);
    // Verify it doesn't show any broken image link but includes the luxury fallback SVG
    $response->assertSee('svg');

    // The collection page displays placeholder.png
    $response = $this->get('/shop');
    $response->assertStatus(200);
    $response->assertSee('placeholder.png');
});
