<?php

declare(strict_types=1);

use App\Models\User;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Product;
use App\Enums\ProductStatus;

beforeEach(function () {
    $this->admin = User::factory()->create([
        'role'              => 'admin',
        'email_verified_at' => now(),
        'status'            => 'active',
    ]);

    $this->category = Category::create([
        'name'      => 'Test Cat',
        'slug'      => 'test-cat',
        'is_active' => true,
    ]);

    $this->brand = Brand::create([
        'name'      => 'Test Brand',
        'slug'      => 'test-brand',
        'is_active' => true,
    ]);
});

test('admin can create product with custom tax rate', function () {
    $response = $this->actingAs($this->admin)->post('/admin/products', [
        'name'              => 'Tax Test Perfume',
        'sku'               => 'TAX-TEST-1',
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'base_price'        => 100.00,
        'stock'             => 10,
        'status'            => ProductStatus::Active->value,
        'tax_rate'          => 12.00,
    ]);

    $response->assertRedirect('/admin/products');
    $this->assertDatabaseHas('products', [
        'sku'      => 'TAX-TEST-1',
        'tax_rate' => 12.00,
    ]);
});

test('admin can edit product tax rate and store decimals', function () {
    $product = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Tax Test Perfume 2',
        'slug'        => 'tax-test-perfume-2',
        'sku'         => 'TAX-TEST-2',
        'base_price'  => 100.00,
        'stock'       => 10,
        'status'      => ProductStatus::Active->value,
        'tax_rate'    => 12.00,
    ]);

    // Update to 5.00
    $response = $this->actingAs($this->admin)->put("/admin/products/{$product->id}", [
        'name'        => 'Tax Test Perfume 2',
        'sku'         => 'TAX-TEST-2',
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'base_price'  => 100.00,
        'stock'       => 10,
        'status'      => ProductStatus::Active->value,
        'tax_rate'    => 5.00,
    ]);

    $response->assertRedirect('/admin/products');
    expect($product->fresh()->tax_rate)->toEqual('5.00');

    // Update to decimal 12.50
    $response = $this->actingAs($this->admin)->put("/admin/products/{$product->id}", [
        'name'        => 'Tax Test Perfume 2',
        'sku'         => 'TAX-TEST-2',
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'base_price'  => 100.00,
        'stock'       => 10,
        'status'      => ProductStatus::Active->value,
        'tax_rate'    => 12.50,
    ]);

    $response->assertRedirect('/admin/products');
    expect($product->fresh()->tax_rate)->toEqual('12.50');
});

test('invalid tax rates are rejected', function (mixed $invalidRate) {
    $response = $this->actingAs($this->admin)->post('/admin/products', [
        'name'              => 'Tax Failure Test',
        'sku'               => 'TAX-FAIL-1',
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'base_price'        => 100.00,
        'stock'             => 10,
        'status'            => ProductStatus::Active->value,
        'tax_rate'          => $invalidRate,
    ]);

    $response->assertSessionHasErrors(['tax_rate']);
})->with([
    -1.00,
    101.00,
    'not-a-number'
]);
