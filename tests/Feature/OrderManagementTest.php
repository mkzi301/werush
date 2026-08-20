<?php

declare(strict_types=1);

use App\Models\User;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductVariant;
use App\Domains\Orders\Models\Order;
use App\Domains\Orders\Models\OrderHistory;
use App\Domains\Inventory\Models\InventoryMovement;
use App\Enums\UserRole;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\Courier;
use App\Enums\PaymentMethod;
use App\Notifications\OrderStatusChangedNotification;
use Illuminate\Support\Facades\Notification;
use App\Domains\Orders\Services\OrderService;

beforeEach(function () {
    // Category
    $this->category = Category::create([
        'name'      => 'Eau de Parfum',
        'slug'      => 'eau-de-parfum',
        'is_active' => true,
    ]);

    // Brand
    $this->brand = Brand::create([
        'name'      => 'Maison Noir',
        'slug'      => 'maison-noir',
        'is_active' => true,
    ]);

    // Product
    $this->product = Product::create([
        'name'              => 'Royal Oud',
        'slug'              => 'royal-oud',
        'sku'               => 'WR-ROUD-001',
        'category_id'       => $this->category->id,
        'brand_id'          => $this->brand->id,
        'short_description' => 'A velvet composition of black oud.',
        'base_price'        => 9000.00,
        'sale_price'        => 8000.00,
        'stock'             => 20,
        'gender'            => 'unisex',
        'longevity'         => '8 hours',
        'fragrance_notes'   => 'Top: Bergamot, Heart: Rose, Base: Oud wood.',
        'ingredients'       => 'Alcohol, Fragrance, Aqua.',
        'rating'            => 4.9,
        'is_active'         => true,
    ]);

    // Variant
    $this->variant = ProductVariant::create([
        'product_id' => $this->product->id,
        'name'       => '100ml',
        'sku'        => 'WR-ROUD-100ML',
        'price'      => null,
        'stock'      => 20,
        'is_active'  => true,
    ]);

    // Customers
    $this->customer = User::factory()->create([
        'role'      => UserRole::Customer,
        'is_active' => true,
    ]);

    $this->otherCustomer = User::factory()->create([
        'role'      => UserRole::Customer,
        'is_active' => true,
    ]);

    // Admin
    $this->admin = User::factory()->create([
        'role'      => UserRole::Admin,
        'is_active' => true,
    ]);

    // Fake notifications to prevent DB writes in SQLite tests
    Notification::fake();
});

// =========================================================================
// SEQUENTIAL NUMBERING TESTS
// =========================================================================

test('sequential order number and invoice number generation', function () {
    $service = app(OrderService::class);
    
    $num1 = $service->generateOrderNumber();
    expect($num1)->toStartWith('WR-');

    $order1 = Order::create([
        'order_number' => $num1,
        'user_id' => $this->customer->id,
        'address_snapshot' => [],
        'subtotal' => 1000.00,
        'total' => 1180.00,
        'payment_method' => PaymentMethod::CashOnDelivery,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    $num2 = $service->generateOrderNumber();
    $year = date('Y');
    expect($num2)->toBe("WR-{$year}-100002");

    $inv1 = $service->generateInvoiceNumber();
    expect($inv1)->toBe("INV-{$year}-000001");
});

// =========================================================================
// STATUS TRANSITION STATE MACHINE TESTS
// =========================================================================

test('valid and invalid status transitions', function () {
    $service = app(OrderService::class);

    $order = Order::create([
        'order_number' => $service->generateOrderNumber(),
        'user_id' => $this->customer->id,
        'address_snapshot' => [],
        'subtotal' => 1000.00,
        'total' => 1180.00,
        'payment_method' => PaymentMethod::CashOnDelivery,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    // 1. Pending -> Paid is valid
    $service->updateOrderStatusAndPaymentStatus($order, OrderStatus::Paid, PaymentStatus::Paid);
    expect($order->fresh()->status)->toBe(OrderStatus::Paid);
    expect($order->fresh()->invoice_number)->toStartWith('INV-');

    // 2. Paid -> Pending is invalid
    expect(fn() => $service->updateOrderStatusAndPaymentStatus($order, OrderStatus::Pending, PaymentStatus::Paid))
        ->toThrow(\Illuminate\Validation\ValidationException::class);

    // 3. Paid -> Processing is valid
    $service->updateOrderStatusAndPaymentStatus($order, OrderStatus::Processing, PaymentStatus::Paid);
    expect($order->fresh()->status)->toBe(OrderStatus::Processing);

    // 4. Processing -> Packed is valid
    $service->updateOrderStatusAndPaymentStatus($order, OrderStatus::Packed, PaymentStatus::Paid);
    expect($order->fresh()->status)->toBe(OrderStatus::Packed);

    // 5. Packed -> Shipped is valid
    $service->updateOrderStatusAndPaymentStatus($order, OrderStatus::Shipped, PaymentStatus::Paid);
    expect($order->fresh()->status)->toBe(OrderStatus::Shipped);
    expect($order->fresh()->shipped_at)->not->toBeNull();

    // 6. Shipped -> Delivered is valid
    $service->updateOrderStatusAndPaymentStatus($order, OrderStatus::Delivered, PaymentStatus::Paid);
    expect($order->fresh()->status)->toBe(OrderStatus::Delivered);
    expect($order->fresh()->delivered_at)->not->toBeNull();

    // 7. Delivered -> Refunded is valid
    $service->updateOrderStatusAndPaymentStatus($order, OrderStatus::Refunded, PaymentStatus::Refunded);
    expect($order->fresh()->status)->toBe(OrderStatus::Refunded);

    // 8. Refunded -> Delivered is invalid
    expect(fn() => $service->updateOrderStatusAndPaymentStatus($order, OrderStatus::Delivered, PaymentStatus::Refunded))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});

// =========================================================================
// SECURITY POLICIES TESTS
// =========================================================================

test('customer can only view, print, and cancel their own orders', function () {
    $service = app(OrderService::class);
    
    $order = Order::create([
        'order_number' => $service->generateOrderNumber(),
        'user_id' => $this->customer->id,
        'address_snapshot' => [],
        'subtotal' => 1000.00,
        'total' => 1180.00,
        'payment_method' => PaymentMethod::CashOnDelivery,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    // Authorized user actions
    $this->actingAs($this->customer);
    $this->get(route('shop.orders.show', $order->id))->assertStatus(200);
    $this->get(route('shop.orders.invoice', $order->id))->assertStatus(200);

    // Unauthorized user actions
    $this->actingAs($this->otherCustomer);
    $this->get(route('shop.orders.show', $order->id))->assertStatus(403);
    $this->get(route('shop.orders.invoice', $order->id))->assertStatus(403);
    $this->post(route('shop.orders.cancel', $order->id))->assertStatus(403);

    // Admin bypasses checks
    $this->actingAs($this->admin);
    $this->get(route('admin.orders.show', $order->id))->assertStatus(200);
});

// =========================================================================
// INVENTORY DEDUCTION & RESTORATION TESTS
// =========================================================================

test('inventory stock restoration on cancellation or refund', function () {
    $service = app(OrderService::class);

    // Create variant with stock 10
    $variant = ProductVariant::create([
        'product_id' => $this->product->id,
        'name'       => '50ml',
        'sku'        => 'WR-ROUD-50ML',
        'price'      => 4000.00,
        'stock'      => 10,
        'is_active'  => true,
    ]);

    // Manually place order mimicking confirmReservation deduction
    $order = Order::create([
        'order_number' => $service->generateOrderNumber(),
        'user_id' => $this->customer->id,
        'address_snapshot' => [],
        'subtotal' => 4000.00,
        'total' => 4720.00,
        'payment_method' => PaymentMethod::CashOnDelivery,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    $order->items()->create([
        'product_id' => $this->product->id,
        'variant_id' => $variant->id,
        'product_name' => $this->product->name,
        'variant_name' => $variant->name,
        'sku' => $variant->sku,
        'unit_price' => 4000.00,
        'quantity' => 2,
        'subtotal' => 8000.00,
    ]);

    // Deduct stock manually first
    $variant->decrement('stock_quantity', 2);
    $variant->decrement('stock', 2);

    expect($variant->fresh()->stock_quantity)->toBe(8);

    // Transition to Cancelled
    $service->updateOrderStatusAndPaymentStatus($order, OrderStatus::Cancelled, PaymentStatus::Pending);
    
    // Check stock restored
    expect($variant->fresh()->stock_quantity)->toBe(10);
    expect($variant->fresh()->stock)->toBe(10);

    // Try restoring again - should return false / prevent duplicate
    $restoredAgain = app(\App\Domains\Inventory\Services\InventoryService::class)->restoreStockForOrder($order);
    expect($restoredAgain)->toBeFalse();
    expect($variant->fresh()->stock_quantity)->toBe(10); // Still 10!
});

// =========================================================================
// NOTIFICATIONS TESTS
// =========================================================================

test('event triggered status notification is dispatched successfully', function () {
    Notification::fake();

    $service = app(OrderService::class);
    
    $order = Order::create([
        'order_number' => $service->generateOrderNumber(),
        'user_id' => $this->customer->id,
        'address_snapshot' => [],
        'subtotal' => 1000.00,
        'total' => 1180.00,
        'payment_method' => PaymentMethod::CashOnDelivery,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    $service->updateOrderStatusAndPaymentStatus($order, OrderStatus::Paid, PaymentStatus::Paid);

    Notification::assertSentTo($this->customer, OrderStatusChangedNotification::class);
});

// =========================================================================
// BULK ACTIONS & DASHBOARD STATS TESTS
// =========================================================================

test('bulk status updates, search filters and statistics', function () {
    $service = app(OrderService::class);

    // Create multiple orders
    $order1 = Order::create([
        'order_number' => $service->generateOrderNumber(),
        'user_id' => $this->customer->id,
        'address_snapshot' => ['recipient_name' => 'John Doe', 'phone' => '9999999999'],
        'subtotal' => 1000.00,
        'total' => 1180.00,
        'payment_method' => PaymentMethod::CashOnDelivery,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    $order2 = Order::create([
        'order_number' => $service->generateOrderNumber(),
        'user_id' => $this->customer->id,
        'address_snapshot' => ['recipient_name' => 'Jane Smith', 'phone' => '8888888888'],
        'subtotal' => 2000.00,
        'total' => 2360.00,
        'payment_method' => PaymentMethod::CashOnDelivery,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    // Verify stats
    $stats = $service->getOrderStatistics();
    expect($stats['pending_count'])->toBe(2);
    expect($stats['total_revenue'])->toBe(3540.00);

    // Bulk status update via Service
    $updated = $service->bulkUpdateStatus([$order1->id, $order2->id], OrderStatus::Paid->value);
    expect($updated)->toBe(2);
    expect($order1->fresh()->status)->toBe(OrderStatus::Paid);
    expect($order2->fresh()->status)->toBe(OrderStatus::Paid);

    // Search filter check
    $filters = ['search' => 'Jane'];
    $results = $service->getPaginatedOrdersForAdmin($filters);
    expect($results->total())->toBe(1);
});

// =========================================================================
// BUY AGAIN CONTEXT TESTING
// =========================================================================

test('buy again checkout flow gracefully updates cart', function () {
    $service = app(OrderService::class);

    $order = Order::create([
        'order_number' => $service->generateOrderNumber(),
        'user_id' => $this->customer->id,
        'address_snapshot' => [],
        'subtotal' => 1000.00,
        'total' => 1180.00,
        'payment_method' => PaymentMethod::CashOnDelivery,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    $order->items()->create([
        'product_id' => $this->product->id,
        'variant_id' => $this->variant->id,
        'product_name' => $this->product->name,
        'variant_name' => $this->variant->name,
        'sku' => $this->variant->sku,
        'unit_price' => 8000.00,
        'quantity' => 1,
        'subtotal' => 8000.00,
    ]);

    $this->actingAs($this->customer);
    $response = $this->post(route('shop.orders.buy_again', $order->id));
    
    $response->assertRedirect(route('shop.cart.index'));
    $response->assertSessionHas('success');

    // Cart should contain item
    $cartItems = app(\App\Domains\Shop\Services\CartService::class)->getItems($this->customer->id);
    expect($cartItems)->not->toBeEmpty();
    expect($cartItems->first()->product_variant_id)->toBe($this->variant->id);
});
