<?php

declare(strict_types=1);

use App\Models\User;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductVariant;
use App\Domains\Orders\Models\Order;
use App\Domains\Orders\Services\OrderService;
use App\Domains\Shop\Services\CartService;
use App\Domains\User\Models\Address;
use App\Enums\PaymentMethod;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;

beforeEach(function () {
    $this->category = Category::create(['name' => 'Fragrance', 'slug' => 'fragrance', 'is_active' => true]);
    $this->brand = Brand::create(['name' => 'WeRush', 'slug' => 'werush', 'is_active' => true]);
    
    $this->customer = User::factory()->create([
        'role'      => \App\Enums\UserRole::Customer,
        'is_active' => true,
    ]);

    $this->address = Address::create([
        'user_id'        => $this->customer->id,
        'label'          => 'Home',
        'recipient_name' => 'John Doe',
        'phone'          => '9876543210',
        'line1'          => '123 Luxury Lane',
        'city'           => 'Mumbai',
        'state'          => 'Maharashtra',
        'postal_code'    => '400001',
        'country'        => 'India',
        'is_default'     => true,
    ]);
});

test('cart order snapshots tax rates and calculated amounts correctly', function () {
    // Product with 18% tax
    $p1 = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Oud Absolute',
        'slug'        => 'oud-absolute',
        'sku'         => 'WR-OUD-18',
        'base_price'  => 1000.00,
        'stock'       => 10,
        'tax_rate'    => 18.00,
    ]);
    $v1 = ProductVariant::create(['product_id' => $p1->id, 'name' => '100ml', 'sku' => 'V1', 'price' => 1000.00, 'stock' => 10]);

    // Add to cart
    app(CartService::class)->add($this->customer->id, $v1->id, 2);

    $orderService = app(OrderService::class);
    $order = $orderService->placeOrderFromCart($this->customer, $this->address->id, PaymentMethod::CashOnDelivery);

    expect($order->items)->toHaveCount(1);
    $item = $order->items->first();
    expect($item->tax_rate)->toEqual(18.00);
    expect($item->tax_amount)->toEqual(360.00); // 2000 * 0.18

    // Parent order total checks
    expect($order->tax_amount)->toEqual(360.00);
    expect($order->total)->toEqual(2610.00); // 2000 + 360 + 250 shipping
});

test('direct order (Buy Now) snapshots tax rate and amount correctly', function () {
    // Product with 12% tax
    $p = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Bergamot fresh',
        'slug'        => 'bergamot-fresh',
        'sku'         => 'WR-BER-12',
        'base_price'  => 1000.00,
        'stock'       => 10,
        'tax_rate'    => 12.00,
    ]);
    $v = ProductVariant::create(['product_id' => $p->id, 'name' => '100ml', 'sku' => 'V2', 'price' => 1000.00, 'stock' => 10]);

    $orderService = app(OrderService::class);
    $order = $orderService->placeDirectOrder($this->customer, $v->id, 1, $this->address->id, PaymentMethod::CashOnDelivery);

    expect($order->items)->toHaveCount(1);
    $item = $order->items->first();
    expect($item->tax_rate)->toEqual(12.00);
    expect($item->tax_amount)->toEqual(120.00); // 1000 * 0.12

    // Parent order checks
    expect($order->tax_amount)->toEqual(120.00);
    expect($order->total)->toEqual(1370.00); // 1000 + 120 + 250 shipping
});

test('mixed tax order stores correct rates and sums correctly', function () {
    $p1 = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Oud A',
        'slug'        => 'oud-a',
        'sku'         => 'O-A',
        'base_price'  => 1000.00,
        'stock'       => 10,
        'tax_rate'    => 18.00,
    ]);
    $v1 = ProductVariant::create(['product_id' => $p1->id, 'name' => '100ml', 'sku' => 'VA', 'price' => 1000.00, 'stock' => 10]);

    $p2 = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Bergamot B',
        'slug'        => 'bergamot-b',
        'sku'         => 'B-B',
        'base_price'  => 1000.00,
        'stock'       => 10,
        'tax_rate'    => 12.00,
    ]);
    $v2 = ProductVariant::create(['product_id' => $p2->id, 'name' => '100ml', 'sku' => 'VB', 'price' => 1000.00, 'stock' => 10]);

    $cart = app(CartService::class);
    $cart->add($this->customer->id, $v1->id, 1);
    $cart->add($this->customer->id, $v2->id, 1);

    $order = app(OrderService::class)->placeOrderFromCart($this->customer, $this->address->id, PaymentMethod::CashOnDelivery);

    expect($order->items)->toHaveCount(2);

    $item1 = $order->items->firstWhere('sku', 'VA');
    $item2 = $order->items->firstWhere('sku', 'VB');

    expect($item1->tax_rate)->toEqual(18.00);
    expect($item1->tax_amount)->toEqual(180.00);

    expect($item2->tax_rate)->toEqual(12.00);
    expect($item2->tax_amount)->toEqual(120.00);

    expect($order->tax_amount)->toEqual(300.00); // 180 + 120
    expect($order->total)->toEqual(2550.00); // 2000 + 300 + 250 shipping
});

test('historical order tax rate integrity is preserved', function () {
    $p = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Olfactory History',
        'slug'        => 'olfactory-history',
        'sku'         => 'HIST-1',
        'base_price'  => 1000.00,
        'stock'       => 10,
        'tax_rate'    => 18.00,
    ]);
    $v = ProductVariant::create(['product_id' => $p->id, 'name' => '100ml', 'sku' => 'HIST-V', 'price' => 1000.00, 'stock' => 10]);

    $order = app(OrderService::class)->placeDirectOrder($this->customer, $v->id, 1, $this->address->id, PaymentMethod::CashOnDelivery);

    expect($order->items->first()->tax_rate)->toEqual(18.00);

    // Modify product tax rate
    $p->update(['tax_rate' => 12.00]);

    // Reload order from DB
    $reloaded = Order::with('items')->find($order->id);
    $item = $reloaded->items->first();

    // Verify historic snapshot remains 18%
    expect($item->tax_rate)->toEqual(18.00);
    expect($item->tax_amount)->toEqual(180.00);
});

test('invoice and details view display updated tax labels and item details', function () {
    $p = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Olfactory Invoice',
        'slug'        => 'olfactory-invoice',
        'sku'         => 'INV-1',
        'base_price'  => 1000.00,
        'stock'       => 10,
        'tax_rate'    => 18.00,
    ]);
    $v = ProductVariant::create(['product_id' => $p->id, 'name' => '100ml', 'sku' => 'INV-V', 'price' => 1000.00, 'stock' => 10]);

    $order = app(OrderService::class)->placeDirectOrder($this->customer, $v->id, 1, $this->address->id, PaymentMethod::CashOnDelivery);

    // Assert show view has the updated label
    $responseShow = $this->actingAs($this->customer)->get(route('shop.orders.show', $order->id));
    $responseShow->assertOk();
    $responseShow->assertSee('GST / Tax');
    $responseShow->assertDontSee('Luxury GST (18%)');

    // Assert invoice view has updated labels and item tax rate/amount details
    $responseInvoice = $this->actingAs($this->customer)->get(route('shop.orders.invoice', $order->id));
    $responseInvoice->assertOk();
    $responseInvoice->assertSee('GST / Tax');
    $responseInvoice->assertSee('GST / Tax: 18.00% (₹180)');
});

test('guest cart calculates product-level tax rates and mixed-tax rates correctly', function () {
    // 1. Create a product with 12.00% tax
    $p12 = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Twelve Percent',
        'slug'        => 'twelve-percent',
        'sku'         => 'TW-12',
        'base_price'  => 1000.00,
        'stock'       => 10,
        'tax_rate'    => 12.00,
    ]);
    $v12 = ProductVariant::create(['product_id' => $p12->id, 'name' => '100ml', 'sku' => 'V-TW12', 'price' => 1000.00, 'stock' => 10]);

    // Store in guest session cart
    session()->put('cart', [
        $v12->id => 1
    ]);

    // Get cart drawer JSON
    $response = $this->getJson(route('shop.cart.index'));
    $response->assertStatus(200);
    $response->assertJsonPath('totals.tax', 120); // 1000 * 0.12
    $response->assertJsonPath('totals.subtotal', 1000);
    $response->assertJsonPath('totals.grand_total', 1370); // 1000 + 120 + 250 shipping

    // 2. Add an 18.00% tax product
    $p18 = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Eighteen Percent',
        'slug'        => 'eighteen-percent',
        'sku'         => 'EI-18',
        'base_price'  => 1000.00,
        'stock'       => 10,
        'tax_rate'    => 18.00,
    ]);
    $v18 = ProductVariant::create(['product_id' => $p18->id, 'name' => '100ml', 'sku' => 'V-EI18', 'price' => 1000.00, 'stock' => 10]);

    // Update guest session cart with both
    session()->put('cart', [
        $v12->id => 1,
        $v18->id => 1,
    ]);

    $response = $this->getJson(route('shop.cart.index'));
    $response->assertStatus(200);
    $response->assertJsonPath('totals.tax', 300); // 120 + 180
    $response->assertJsonPath('totals.subtotal', 2000);
    $response->assertJsonPath('totals.grand_total', 2550); // 2000 + 300 + 250 shipping

    // 3. Add a 0% tax product
    $p0 = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Zero Percent',
        'slug'        => 'zero-percent',
        'sku'         => 'ZE-0',
        'base_price'  => 1000.00,
        'stock'       => 10,
        'tax_rate'    => 0.00,
    ]);
    $v0 = ProductVariant::create(['product_id' => $p0->id, 'name' => '100ml', 'sku' => 'V-ZE0', 'price' => 1000.00, 'stock' => 10]);

    // Update guest session cart with all three
    session()->put('cart', [
        $v12->id => 1,
        $v18->id => 1,
        $v0->id  => 1,
    ]);

    $response = $this->getJson(route('shop.cart.index'));
    $response->assertStatus(200);
    $response->assertJsonPath('totals.tax', 300); // 120 + 180 + 0
    $response->assertJsonPath('totals.subtotal', 3000);
    $response->assertJsonPath('totals.grand_total', 3550); // 3000 + 300 + 250 shipping
});
