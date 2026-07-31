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
        'name'      => 'Extrait de Parfum',
        'slug'      => 'extrait-de-parfum',
        'is_active' => true,
    ]);

    $this->brand = Brand::create([
        'name'      => 'Maison WeRush',
        'slug'      => 'maison-werush',
        'is_active' => true,
    ]);
});

test('homepage and collection page render product images successfully', function () {
    // 1. Create a product
    $product = Product::create([
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'name'              => 'Oud Imperial Lux',
        'slug'              => 'oud-imperial-lux',
        'sku'               => 'WR-OIL-100',
        'short_description' => 'A luxurious scent',
        'base_price'        => 350.00,
        'stock'             => 15,
        'status'            => ProductStatus::Active->value,
        'is_featured'       => true,
    ]);

    // 2. Put fake files in public storage
    Storage::disk('public')->put('products/test-image.jpg', 'dummy');
    Storage::disk('public')->put('products/thumbs/test-image.jpg', 'dummy');

    // 3. Attach a primary image record in the database
    $image = ProductImage::create([
        'product_id' => $product->id,
        'path'       => 'products/test-image.jpg',
        'alt_text'   => 'Oud Imperial Lux Bottle',
        'is_primary' => true,
        'sort_order' => 1,
    ]);

    // 3. Visit the homepage and assert the image url is present
    $homeResponse = $this->get('/');
    $homeResponse->assertStatus(200);
    // Since it uses primary_image->thumbnail_url or primary_image->medium_url, it should contain products/thumbs/test-image.jpg or similar
    $homeResponse->assertSee('storage/products/thumbs/test-image.jpg');

    // 4. Visit the shop/collection index and assert image url is present
    $collectionResponse = $this->get('/shop');
    $collectionResponse->assertStatus(200);
    $collectionResponse->assertSee('storage/products/thumbs/test-image.jpg');
});
