<?php

declare(strict_types=1);

use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductImage;
use App\Domains\Shop\Services\ProductService;
use App\Enums\ProductStatus;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->category = Category::create([
        'name'      => 'Aroma de Lux',
        'slug'      => 'aroma-de-lux',
        'is_active' => true,
    ]);

    $this->brand = Brand::create([
        'name'      => 'Vapor WeRush',
        'slug'      => 'vapor-werush',
        'is_active' => true,
    ]);

    $this->productService = app(ProductService::class);
});

test('uploading a JPG creates WebP versions of resized images', function () {
    // 1. Create a product
    $product = Product::create([
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'name'              => 'Amber Nectar',
        'slug'              => 'amber-nectar',
        'sku'               => 'WR-AN-100',
        'short_description' => 'A sweet scent',
        'base_price'        => 600.00,
        'stock'             => 20,
        'status'            => ProductStatus::Active->value,
    ]);

    // Create a fake JPG file
    $file = UploadedFile::fake()->image('perfume.jpg');

    // 2. Upload using ProductService
    $this->productService->uploadProductImages($product, [$file]);

    // Assert that the image was created
    $imageRecord = $product->images()->first();
    expect($imageRecord)->not->toBeNull();

    // Verify the original file remains in JPG
    $filename = basename($imageRecord->path);
    expect($filename)->toEndWith('.jpg');
    Storage::disk('public')->assertExists("products/{$filename}");

    // Verify that thumbs, medium, and large versions were saved as WebP!
    $filenameWebp = pathinfo($filename, PATHINFO_FILENAME) . '.webp';
    Storage::disk('public')->assertExists("products/thumbs/{$filenameWebp}");
    Storage::disk('public')->assertExists("products/medium/{$filenameWebp}");
    Storage::disk('public')->assertExists("products/large/{$filenameWebp}");

    // Verify accessors return WebP URLs
    expect($imageRecord->thumbnail_url)->toContain("products/thumbs/{$filenameWebp}");
    expect($imageRecord->medium_url)->toContain("products/medium/{$filenameWebp}");
    expect($imageRecord->large_url)->toContain("products/large/{$filenameWebp}");
});

test('missing WebP version falls back to original JPG extension', function () {
    // 1. Create a product
    $product = Product::create([
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'name'              => 'Crystal Mist',
        'slug'              => 'crystal-mist',
        'sku'               => 'WR-CM-100',
        'short_description' => 'A clear mist',
        'base_price'        => 400.00,
        'stock'             => 10,
        'status'            => ProductStatus::Active->value,
    ]);

    // Put a raw JPG image file in storage but DO NOT put a WebP file
    Storage::disk('public')->put('products/test-mist.jpg', 'dummy content');
    Storage::disk('public')->put('products/thumbs/test-mist.jpg', 'dummy content');

    $imageRecord = ProductImage::create([
        'product_id' => $product->id,
        'path'       => 'products/test-mist.jpg',
        'is_primary' => true,
        'sort_order' => 1,
    ]);

    // Assert that thumbnail_url falls back to the JPG file
    expect($imageRecord->thumbnail_url)->toContain('products/thumbs/test-mist.jpg');
    expect($imageRecord->thumbnail_url)->not->toContain('.webp');
});

test('deleting a product image removes both original and WebP versions', function () {
    // 1. Create a product
    $product = Product::create([
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'name'              => 'Rose Scent',
        'slug'              => 'rose-scent',
        'sku'               => 'WR-RS-100',
        'short_description' => 'A rose scent',
        'base_price'        => 380.00,
        'stock'             => 14,
        'status'            => ProductStatus::Active->value,
    ]);

    $file = UploadedFile::fake()->image('rose.jpg');
    $this->productService->uploadProductImages($product, [$file]);

    $imageRecord = $product->images()->first();
    $filename = basename($imageRecord->path);
    $filenameWebp = pathinfo($filename, PATHINFO_FILENAME) . '.webp';

    // Verify all exist before deleting
    Storage::disk('public')->assertExists("products/{$filename}");
    Storage::disk('public')->assertExists("products/thumbs/{$filenameWebp}");

    // 2. Delete using ProductService
    $this->productService->deleteProductImage($imageRecord);

    // Verify all are removed
    Storage::disk('public')->assertMissing("products/{$filename}");
    Storage::disk('public')->assertMissing("products/thumbs/{$filenameWebp}");
    Storage::disk('public')->assertMissing("products/medium/{$filenameWebp}");
    Storage::disk('public')->assertMissing("products/large/{$filenameWebp}");
});
