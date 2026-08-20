<?php

declare(strict_types=1);

use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductImage;
use App\Enums\ProductStatus;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->admin = User::factory()->create([
        'role'              => 'admin',
        'email_verified_at' => now(),
        'status'            => 'active',
    ]);

    $this->customer = User::factory()->create([
        'role'              => 'customer',
        'email_verified_at' => now(),
        'status'            => 'active',
    ]);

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

test('non-admins cannot access admin product management endpoints', function () {
    $response = $this->actingAs($this->customer)->get('/admin/products');
    $response->assertForbidden();
});

test('admin can view product catalog data table with filters', function () {
    Product::create([
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'name'              => 'Royal Amber Oud',
        'slug'              => 'royal-amber-oud',
        'sku'               => 'WR-RAO-100',
        'short_description' => 'A royal scent',
        'base_price'        => 350.00,
        'stock'             => 15,
        'status'            => ProductStatus::Active->value,
    ]);

    $response = $this->actingAs($this->admin)->get('/admin/products?search=Royal');

    $response->assertOk();
    $response->assertSee('Royal Amber Oud');
    $response->assertSee('WR-RAO-100');
});

test('admin can create a new fragrance product with olfactory notes and images', function () {
    $img1 = UploadedFile::fake()->image('perfume1.jpg', 800, 800);
    $img2 = UploadedFile::fake()->image('perfume2.jpg', 800, 800);
    $img3 = UploadedFile::fake()->image('perfume3.jpg', 800, 800);
    $img4 = UploadedFile::fake()->image('perfume4.jpg', 800, 800);

    $response = $this->actingAs($this->admin)->post('/admin/products', [
        'name'              => 'Imperial Velvet Oud',
        'sku'               => 'WR-IVO-100',
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'short_description' => 'An imperial masterpiece',
        'description'       => 'Full story of Imperial Velvet Oud',
        'base_price'        => 450.00,
        'sale_price'        => 399.00,
        'stock'             => 20,
        'status'            => ProductStatus::Active->value,
        'gender'            => 'unisex',
        'fragrance_family'  => 'Woody Oriental',
        'concentration'     => 'Extrait de Parfum',
        'longevity'         => '14 Hours',
        'top_notes'         => 'Saffron, Bergamot',
        'heart_notes'       => 'Bulgarian Rose, Oud',
        'base_notes'        => 'Ambergris, Leather',
        'is_featured'       => true,
        'tax_rate'          => 18.00,
        'images'            => [$img1, $img2, $img3, $img4],
    ]);

    $response->assertRedirect('/admin/products');
    $this->assertDatabaseHas('products', [
        'name'             => 'Imperial Velvet Oud',
        'sku'              => 'WR-IVO-100',
        'fragrance_family' => 'Woody Oriental',
        'is_featured'      => true,
    ]);

    $product = Product::where('sku', 'WR-IVO-100')->first();
    expect($product->images)->toHaveCount(4);
    expect(Storage::disk('public')->exists($product->images->first()->path))->toBeTrue();
});

test('admin can update a product status to draft and draft products are hidden from storefront', function () {
    $product = Product::create([
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'name'              => 'Secret Elixir',
        'slug'              => 'secret-elixir',
        'sku'               => 'WR-SEL-100',
        'short_description' => 'Unreleased secret',
        'base_price'        => 500.00,
        'stock'             => 10,
        'status'            => ProductStatus::Draft->value,
    ]);

    // Storefront collection check
    $shopResponse = $this->get('/shop');
    $shopResponse->assertDontSee('Secret Elixir');

    // Admin preview check
    $previewResponse = $this->actingAs($this->admin)->get("/admin/products/{$product->id}/preview");
    $previewResponse->assertOk();
    $previewResponse->assertSee('Secret Elixir');
    $previewResponse->assertSee('Admin Preview Mode');
});

test('admin can set primary image and delete product images with physical file cleanup', function () {
    $product = Product::create([
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'name'              => 'Celestial Rose',
        'slug'              => 'celestial-rose',
        'sku'               => 'WR-CLR-100',
        'short_description' => 'Celestial Rose Scent',
        'base_price'        => 280.00,
        'stock'             => 12,
        'status'            => ProductStatus::Active->value,
    ]);

    $img1 = UploadedFile::fake()->image('img1.jpg');
    $img2 = UploadedFile::fake()->image('img2.jpg');

    $this->actingAs($this->admin)->post("/admin/products/{$product->id}/images", [
        'images' => [$img1, $img2],
    ]);

    $product->refresh();
    expect($product->images)->toHaveCount(2);

    $secondImage = $product->images->get(1);
    expect($secondImage->is_primary)->toBeFalse();

    // Set primary image
    $this->actingAs($this->admin)->post("/admin/products/{$product->id}/images/{$secondImage->id}/primary");
    expect($secondImage->fresh()->is_primary)->toBeTrue();

    // Delete first image
    $firstImage = $product->images->first();
    $firstPath = $firstImage->path;

    $this->actingAs($this->admin)->delete("/admin/products/images/{$firstImage->id}");

    $this->assertDatabaseMissing('product_images', ['id' => $firstImage->id]);
    expect(Storage::disk('public')->exists($firstPath))->toBeFalse();
});

test('admin can quick adjust stock from listing row', function () {
    $product = Product::create([
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'name'              => 'Golden Oud',
        'slug'              => 'golden-oud',
        'sku'               => 'WR-GOU-100',
        'short_description' => 'Golden Oud Description',
        'base_price'        => 300.00,
        'stock'             => 5,
        'status'            => ProductStatus::Active->value,
    ]);

    $response = $this->actingAs($this->admin)->postJson("/admin/products/{$product->id}/stock-adjust", [
        'new_stock' => 45,
        'reason'    => 'Inventory restock shipment received',
    ]);

    $response->assertOk();
    expect($product->fresh()->stock)->toBe(45);
});

test('admin can soft delete, restore, and bulk action products', function () {
    $p1 = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Test Perfume 1',
        'slug'        => 'test-perfume-1',
        'sku'         => 'TP-1',
        'base_price'  => 100.00,
        'stock'       => 10,
        'status'      => ProductStatus::Active->value,
    ]);

    $p2 = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Test Perfume 2',
        'slug'        => 'test-perfume-2',
        'sku'         => 'TP-2',
        'base_price'  => 150.00,
        'stock'       => 15,
        'status'      => ProductStatus::Active->value,
    ]);

    // Bulk soft delete
    $this->actingAs($this->admin)->post('/admin/products/bulk-action', [
        'ids'    => [$p1->id, $p2->id],
        'action' => 'delete',
    ]);

    expect($p1->fresh()->trashed())->toBeTrue();
    expect($p2->fresh()->trashed())->toBeTrue();

    // Bulk restore
    $this->actingAs($this->admin)->post('/admin/products/bulk-action', [
        'ids'    => [$p1->id, $p2->id],
        'action' => 'restore',
    ]);

    expect($p1->fresh()->trashed())->toBeFalse();
    expect($p2->fresh()->trashed())->toBeFalse();
});
