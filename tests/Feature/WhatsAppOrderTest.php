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
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->category = Category::create(['name' => 'Fragrance', 'slug' => 'fragrance', 'is_active' => true]);
    $this->brand = Brand::create(['name' => 'WeRush', 'slug' => 'werush', 'is_active' => true]);

    $this->customer = User::factory()->create([
        'role'      => \App\Enums\UserRole::Customer,
        'is_active' => true,
    ]);

    $this->anotherCustomer = User::factory()->create([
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

    $this->anotherAddress = Address::create([
        'user_id'        => $this->anotherCustomer->id,
        'label'          => 'Office',
        'recipient_name' => 'Jane Smith',
        'phone'          => '9123456789',
        'line1'          => '456 Corporate Towers',
        'city'           => 'Bangalore',
        'state'          => 'Karnataka',
        'postal_code'    => '560001',
        'country'        => 'India',
        'is_default'     => true,
    ]);

    $this->product = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Royal Gold',
        'slug'        => 'royal-gold',
        'sku'         => 'WR-RG-100',
        'base_price'  => 1000.00,
        'stock'       => 5,
        'tax_rate'    => 12.00,
    ]);

    $this->variant = ProductVariant::create([
        'product_id'      => $this->product->id,
        'name'            => '100ml',
        'sku'             => 'V-RG',
        'price'           => 1000.00,
        'stock'           => 5,
        'stock_quantity'  => 5,
        'track_inventory' => true,
        'is_active'       => true,
    ]);

    config(['werush.whatsapp.order_number' => '+91 (987) 654-3210']);
});

test('cod order is created successfully and generates whatsapp redirect url in session', function () {
    app(CartService::class)->add($this->customer->id, $this->variant->id, 2);

    $response = $this->actingAs($this->customer)->post('/checkout/place', [
        'address_id'     => $this->address->id,
        'payment_method' => 'cod',
        'notes'          => 'Leave at the door',
    ]);

    $order = Order::latest('id')->first();
    expect($order)->not->toBeNull();

    $response->assertRedirect(route('shop.orders.show', $order->id));
    $response->assertSessionHas('whatsapp_url');

    expect($order->payment_method)->toBe(PaymentMethod::CashOnDelivery);
    expect($order->status)->toBe(OrderStatus::Pending);
    expect($order->payment_status)->toBe(PaymentStatus::Pending);

    // Verify inventory reserved
    expect($this->variant->fresh()->stock)->toBe(3); // 5 - 2
});

test('generated whatsapp url matches spec and sanitizes number', function () {
    $order = app(OrderService::class)->placeDirectOrder(
        $this->customer,
        $this->variant->id,
        1,
        $this->address->id,
        PaymentMethod::CashOnDelivery
    );

    $url = app(OrderService::class)->generateWhatsAppUrl($order);

    // Cleans +91 (987) 654-3210 -> 919876543210
    expect($url)->toContain('https://wa.me/919876543210?text=');

    $decoded = rawurldecode(parse_url($url, PHP_URL_QUERY));
    
    expect($decoded)->toContain("text=Hello WeRush,");
    expect($decoded)->toContain("Order Number: {$order->order_number}");
    expect($decoded)->toContain("Royal Gold — 100ml (SKU: V-RG) — 1 × ₹1,000");
    expect($decoded)->toContain("Tax: 12.00% (₹120)");
    expect($decoded)->toContain("Grand Total: ₹1,370"); // 1000 + 120 + 250 shipping
    expect($decoded)->toContain("Payment Method: Cash on Delivery");
    expect($decoded)->toContain("Payment Status: Pending");
});

test('customer cannot use another customer address', function () {
    app(CartService::class)->add($this->customer->id, $this->variant->id, 1);

    // Use another address
    $response = $this->actingAs($this->customer)->post('/checkout/place', [
        'address_id'     => $this->anotherAddress->id,
        'payment_method' => 'cod',
    ]);

    $response->assertSessionHasErrors(['address_id']);
});

test('insufficient stock prevents order creation', function () {
    app(CartService::class)->add($this->customer->id, $this->variant->id, 4);

    // Deplete stock in database
    $this->variant->update(['stock' => 2, 'stock_quantity' => 2]);

    $response = $this->actingAs($this->customer)->post('/checkout/place', [
        'address_id'     => $this->address->id,
        'payment_method' => 'cod',
    ]);

    $response->assertSessionHasErrors(['cart']);
});

test('manually submitting razorpay is rejected server-side', function () {
    app(CartService::class)->add($this->customer->id, $this->variant->id, 1);

    $response = $this->actingAs($this->customer)->post('/checkout/place', [
        'address_id'     => $this->address->id,
        'payment_method' => 'razorpay',
    ]);

    $response->assertSessionHasErrors(['payment_method']);
    expect(session()->get('errors')->first('payment_method'))->toBe('Razorpay is currently unavailable.');
});

test('legacy whatsapp orders migrated to COD can be loaded and viewed on order details page', function () {
    // 1. Create a legacy order in the database with payment_method = 'whatsapp' directly bypassing Eloquent casts
    $orderId = DB::table('orders')->insertGetId([
        'order_number' => 'WR-2026-999999',
        'user_id' => $this->customer->id,
        'address_snapshot' => json_encode($this->address->toArray()),
        'subtotal' => 1000.00,
        'total' => 1120.00,
        'payment_method' => 'whatsapp',
        'payment_status' => PaymentStatus::Pending->value,
        'status' => OrderStatus::Pending->value,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // 2. Run the migration update logic
    DB::table('orders')
        ->where('payment_method', 'whatsapp')
        ->update(['payment_method' => 'cod']);

    // 3. Hydrate via Eloquent and check
    $order = Order::find($orderId);
    expect($order->payment_method)->toBe(PaymentMethod::CashOnDelivery);

    // 4. View details page through HTTP request
    $response = $this->actingAs($this->customer)->get(route('shop.orders.show', $orderId));
    $response->assertStatus(200);
    $response->assertSee('WR-2026-999999');
    $response->assertSee('Cash on Delivery');
});
