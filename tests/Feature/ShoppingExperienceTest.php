<?php

declare(strict_types=1);

use App\Models\User;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductVariant;
use App\Domains\Shop\Models\CartItem;
use App\Domains\User\Models\Address;
use App\Domains\Orders\Models\Order;
use App\Enums\UserRole;

beforeEach(function () {
    // 1. Create category & brand directly
    $this->category = Category::create([
        'name'      => 'Eau de Parfum',
        'slug'      => 'eau-de-parfum',
        'is_active' => true,
    ]);

    $this->brand = Brand::create([
        'name'      => 'Maison Noir',
        'slug'      => 'maison-noir',
        'is_active' => true,
    ]);

    // 2. Create product directly
    $this->product = Product::create([
        'name'              => 'Royal Oud',
        'slug'              => 'royal-oud',
        'sku'               => 'WR-ROUD-001',
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'short_description' => 'A velvet composition of black oud.',
        'base_price'        => 9000.00,
        'sale_price'        => 8000.00,
        'stock'             => 10,
        'gender'            => 'unisex',
        'longevity'         => '8 hours',
        'fragrance_notes'   => 'Top: Bergamot, Heart: Rose, Base: Oud wood.',
        'ingredients'       => 'Alcohol, Fragrance, Aqua.',
        'rating'            => 4.9,
        'is_active'         => true,
    ]);

    // 3. Create variant directly
    $this->variant = ProductVariant::create([
        'product_id' => $this->product->id,
        'name'       => '100ml',
        'sku'        => 'WR-ROUD-100ML',
        'price'      => null,
        'stock'      => 10,
        'is_active'  => true,
    ]);

    // 4. Create customer using UserFactory (UserFactory is valid)
    $this->customer = User::factory()->create([
        'role'      => UserRole::Customer,
        'is_active' => true,
    ]);
});

// =========================================================================
// Shop Page, Search & Filters Tests
// =========================================================================

test('shop page loads successfully', function () {
    $response = $this->get('/shop');
    $response->assertStatus(200);
});

test('shop page search functionality works', function () {
    // Search keyword that matches notes
    $response = $this->get('/shop?search=Oud');
    $response->assertStatus(200);
    $response->assertSee('Royal Oud');

    // Search keyword that does not match
    $response2 = $this->get('/shop?search=Lavender');
    $response2->assertStatus(200);
    $response2->assertDontSee('Royal Oud');
});

test('shop page category and brand filtering works', function () {
    // Filter by matching category slug
    $response = $this->get('/shop?category=eau-de-parfum');
    $response->assertStatus(200);
    $response->assertSee('Royal Oud');

    // Filter by unmatched category slug
    $response2 = $this->get('/shop?category=cologne');
    $response2->assertStatus(200);
    $response2->assertDontSee('Royal Oud');
});

// =========================================================================
// Product Details Page Tests
// =========================================================================

test('product details page loads successfully', function () {
    $response = $this->get("/product/{$this->product->slug}");
    
    $response->assertStatus(200);
    $response->assertSee('Royal Oud');
    $response->assertSee('Composition');
});

test('invalid product slug returns 404 error', function () {
    $response = $this->get('/product/non-existent-perfume');
    
    $response->assertStatus(404);
});

// =========================================================================
// Wishlist System Tests
// =========================================================================

test('authenticated customer can add fragrance to wishlist', function () {
    $response = $this->actingAs($this->customer)->post('/wishlist/add', [
        'product_id' => $this->product->id,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('wishlists', [
        'user_id'    => $this->customer->id,
        'product_id' => $this->product->id,
    ]);
});

test('guest user is redirected to login when accessing wishlist', function () {
    $response = $this->post('/wishlist/add', [
        'product_id' => $this->product->id,
    ]);

    $response->assertRedirect(route('login'));
});

// =========================================================================
// Cart System Tests
// =========================================================================

test('customer can add item to database cart', function () {
    $response = $this->actingAs($this->customer)->post('/cart/add', [
        'product_variant_id' => $this->variant->id,
        'quantity'           => 2,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('cart_items', [
        'user_id'            => $this->customer->id,
        'product_variant_id' => $this->variant->id,
        'quantity'           => 2,
    ]);
});

test('customer can update cart item quantity', function () {
    CartItem::create([
        'user_id'            => $this->customer->id,
        'product_variant_id' => $this->variant->id,
        'quantity'           => 1,
    ]);

    $response = $this->actingAs($this->customer)->post("/cart/update/{$this->variant->id}", [
        'quantity' => 3,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('cart_items', [
        'user_id'            => $this->customer->id,
        'product_variant_id' => $this->variant->id,
        'quantity'           => 3,
    ]);
});

test('customer can remove item from cart', function () {
    CartItem::create([
        'user_id'            => $this->customer->id,
        'product_variant_id' => $this->variant->id,
        'quantity'           => 1,
    ]);

    $response = $this->actingAs($this->customer)->post("/cart/remove/{$this->variant->id}");

    $response->assertRedirect();
    $this->assertDatabaseMissing('cart_items', [
        'user_id'            => $this->customer->id,
        'product_variant_id' => $this->variant->id,
    ]);
});

// =========================================================================
// Checkout & Order Placement Tests
// =========================================================================

test('address is required to confirm order placement', function () {
    CartItem::create([
        'user_id'            => $this->customer->id,
        'product_variant_id' => $this->variant->id,
        'quantity'           => 1,
    ]);

    // Attempt order placement without address
    $response = $this->actingAs($this->customer)->post('/checkout/place', [
        'payment_method' => 'cod',
    ]);

    $response->assertSessionHasErrors(['address_id']);
});

test('order creation and inventory reduction works', function () {
    // 1. Create a saved address
    $address = Address::create([
        'user_id'        => $this->customer->id,
        'label'          => 'Home',
        'recipient_name' => 'Alexander Mercer',
        'phone'          => '+919876543210',
        'line1'          => 'Rose Lane, 4B',
        'city'           => 'Mumbai',
        'state'          => 'Maharashtra',
        'postal_code'    => '400001',
        'country'        => 'India',
        'is_default'     => true,
    ]);

    // 2. Add item to cart
    CartItem::create([
        'user_id'            => $this->customer->id,
        'product_variant_id' => $this->variant->id,
        'quantity'           => 2,
    ]);

    $initialVariantStock = $this->variant->stock; // 10
    $initialProductStock = $this->product->stock; // 10

    // 3. Place order
    $response = $this->actingAs($this->customer)->post('/checkout/place', [
        'address_id'     => $address->id,
        'payment_method' => 'cod',
        'notes'          => 'Fragile parcel',
    ]);

    $response->assertRedirect();
    
    // 4. Assert order and order_items records exist
    $this->assertDatabaseHas('orders', [
        'user_id'    => $this->customer->id,
        'address_id' => $address->id,
    ]);

    // 5. Assert cart was cleared
    $this->assertDatabaseMissing('cart_items', [
        'user_id' => $this->customer->id,
    ]);

    // 6. Assert stock level was decremented correctly by 2 units
    expect($this->variant->fresh()->stock)->toBe($initialVariantStock - 2);
    expect($this->product->fresh()->stock)->toBe($initialProductStock - 2);
});

// =========================================================================
// Authorization & Access Control Tests
// =========================================================================

test('customer cannot access another user order invoices', function () {
    $anotherCustomer = User::factory()->create(['role' => UserRole::Customer]);
    
    $order = Order::create([
        'user_id'          => $anotherCustomer->id,
        'order_number'     => 'WR-ANOTHER-ORDER',
        'address_snapshot' => [],
        'subtotal'         => 9000,
        'discount_amount'  => 0,
        'shipping_amount'  => 0,
        'tax_amount'       => 0,
        'total'            => 9000,
        'payment_method'   => 'cod',
        'payment_status'   => 'pending',
        'status'           => 'pending',
    ]);

    // Attempt to access other user's order details
    $response = $this->actingAs($this->customer)->get("/orders/{$order->id}");

    $response->assertStatus(403);
});
