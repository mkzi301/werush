<?php

declare(strict_types=1);

use App\Models\User;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductVariant;
use App\Domains\Orders\Models\Order;
use App\Domains\Payments\Models\Payment;
use App\Enums\UserRole;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;
use App\Notifications\PaymentSuccessfulNotification;
use App\Notifications\PaymentFailedNotification;
use App\Notifications\PaymentCancelledNotification;
use App\Notifications\PaymentRefundedNotification;
use Illuminate\Support\Facades\Notification;
use App\Domains\Payments\Services\PaymentService;

beforeEach(function () {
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

    $this->variant = ProductVariant::create([
        'product_id' => $this->product->id,
        'name'       => '100ml',
        'sku'        => 'WR-ROUD-100ML',
        'price'      => null,
        'stock'      => 20,
        'is_active'  => true,
    ]);

    $this->customer = User::factory()->create([
        'role'      => UserRole::Customer,
        'is_active' => true,
    ]);

    $this->admin = User::factory()->create([
        'role'      => UserRole::Admin,
        'is_active' => true,
    ]);

    // Force default gateway config in testing to mock
    config(['payment.default' => 'mock']);

    Notification::fake();
});

// =========================================================================
// MOCK CHEKOUT PAY FLOW TESTS
// =========================================================================

test('checkout redirects to payment gate if online method is chosen', function () {
    $order = Order::create([
        'order_number' => 'WR-' . date('Y') . '-100005',
        'user_id' => $this->customer->id,
        'address_snapshot' => ['recipient_name' => 'John', 'phone' => '1234567890'],
        'subtotal' => 8000.00,
        'total' => 9440.00,
        'payment_method' => PaymentMethod::Razorpay,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    $this->actingAs($this->customer);

    $response = $this->get(route('shop.payments.pay', $order->id));
    
    $response->assertStatus(200);
    $response->assertViewHas('payment');
    
    $payment = $response->viewData('payment');
    expect($payment->status)->toBe(PaymentStatus::Pending);
});

test('simulating successful payment updates status and triggers invoice', function () {
    $order = Order::create([
        'order_number' => 'WR-' . date('Y') . '-100006',
        'user_id' => $this->customer->id,
        'address_snapshot' => [],
        'subtotal' => 8000.00,
        'total' => 9440.00,
        'payment_method' => PaymentMethod::Razorpay,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    $payment = app(PaymentService::class)->createPayment($order);

    $this->actingAs($this->customer);
    
    $response = $this->post(route('shop.payments.mock.success', $payment->payment_id));
    $response->assertRedirect(route('shop.orders.show', $order->id));

    expect($payment->fresh()->status)->toBe(PaymentStatus::Paid);
    expect($order->fresh()->status)->toBe(OrderStatus::Paid);
    expect($order->fresh()->payment_status)->toBe(PaymentStatus::Paid);
    expect($order->fresh()->invoice_number)->not->toBeNull();

    Notification::assertSentTo($this->customer, PaymentSuccessfulNotification::class);
});

test('simulating failed payment records failure and keeps order pending', function () {
    $order = Order::create([
        'order_number' => 'WR-' . date('Y') . '-100007',
        'user_id' => $this->customer->id,
        'address_snapshot' => [],
        'subtotal' => 8000.00,
        'total' => 9440.00,
        'payment_method' => PaymentMethod::Razorpay,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    $payment = app(PaymentService::class)->createPayment($order);

    $this->actingAs($this->customer);
    
    $response = $this->post(route('shop.payments.mock.fail', $payment->payment_id));
    
    expect($payment->fresh()->status)->toBe(PaymentStatus::Failed);
    expect($order->fresh()->status)->toBe(OrderStatus::Pending);
    expect($order->fresh()->payment_status)->toBe(PaymentStatus::Pending);

    Notification::assertSentTo($this->customer, PaymentFailedNotification::class);
});

test('simulating cancelled payment records cancellation and cancels order', function () {
    $order = Order::create([
        'order_number' => 'WR-' . date('Y') . '-100008',
        'user_id' => $this->customer->id,
        'address_snapshot' => [],
        'subtotal' => 8000.00,
        'total' => 9440.00,
        'payment_method' => PaymentMethod::Razorpay,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    $payment = app(PaymentService::class)->createPayment($order);

    $this->actingAs($this->customer);
    
    $response = $this->post(route('shop.payments.mock.cancel', $payment->payment_id));

    expect($payment->fresh()->status)->toBe(PaymentStatus::Cancelled);
    expect($order->fresh()->status)->toBe(OrderStatus::Cancelled);
    expect($order->fresh()->payment_status)->toBe(PaymentStatus::Cancelled);

    Notification::assertSentTo($this->customer, PaymentCancelledNotification::class);
});

// =========================================================================
// REFUNDS & STOCK INTEGRATION TESTS
// =========================================================================

test('refunding captures updates stock and logs histories', function () {
    $order = Order::create([
        'order_number' => 'WR-' . date('Y') . '-100009',
        'user_id' => $this->customer->id,
        'address_snapshot' => [],
        'subtotal' => 8000.00,
        'total' => 9440.00,
        'payment_method' => PaymentMethod::Razorpay,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    // Create item to test stock restoration on refund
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

    // Manually decrement variant stock to mimic checkout reservation
    $this->variant->decrement('stock_quantity', 1);
    $this->variant->decrement('stock', 1);
    expect($this->variant->fresh()->stock_quantity)->toBe(19);

    $payment = app(PaymentService::class)->createPayment($order);
    
    // Complete payment
    app(PaymentService::class)->processSuccess($payment, [
        'provider_payment_id' => 'mock_pay_9999',
    ]);

    expect($this->variant->fresh()->stock_quantity)->toBe(19); // Stays at 19 since it's Paid

    // Run Refund as Admin
    $this->actingAs($this->admin);
    $response = $this->post(route('admin.payments.refund', $payment->id), [
        'reason' => 'Customer returned item',
    ]);

    $response->assertRedirect();
    
    expect($payment->fresh()->status)->toBe(PaymentStatus::Refunded);
    expect($order->fresh()->status)->toBe(OrderStatus::Refunded);
    expect($order->fresh()->payment_status)->toBe(PaymentStatus::Refunded);

    // Stock should be restored
    expect($this->variant->fresh()->stock_quantity)->toBe(20);
    expect($this->variant->fresh()->stock)->toBe(20);

    Notification::assertSentTo($this->customer, PaymentRefundedNotification::class);
});

// =========================================================================
// RETRY CHEKOUT TESTS
// =========================================================================

test('failed/cancelled payment checkout sessions can be retried', function () {
    $order = Order::create([
        'order_number' => 'WR-' . date('Y') . '-100010',
        'user_id' => $this->customer->id,
        'address_snapshot' => [],
        'subtotal' => 8000.00,
        'total' => 9440.00,
        'payment_method' => PaymentMethod::Razorpay,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    $payment = app(PaymentService::class)->createPayment($order);
    app(PaymentService::class)->processCancel($payment);

    expect($payment->fresh()->status)->toBe(PaymentStatus::Cancelled);

    $this->actingAs($this->customer);
    
    // POST Retry creates new checkout session
    $response = $this->post(route('shop.payments.retry', $payment->payment_id));

    $response->assertRedirect(route('shop.payments.pay', $order->id));
    
    // Order should have another payment record created
    expect($order->payments()->count())->toBe(2);
    expect($order->fresh()->payments->first()->status)->toBe(PaymentStatus::Pending);
});

// =========================================================================
// WEBHOOK INGESTION & SECURITY TESTS
// =========================================================================

test('payment webhook validates signature and processes success', function () {
    $order = Order::create([
        'order_number' => 'WR-' . date('Y') . '-100011',
        'user_id' => $this->customer->id,
        'address_snapshot' => [],
        'subtotal' => 8000.00,
        'total' => 9440.00,
        'payment_method' => PaymentMethod::Razorpay,
        'payment_status' => PaymentStatus::Pending,
        'status' => OrderStatus::Pending,
    ]);

    $payment = app(PaymentService::class)->createPayment($order);

    // Call webhook endpoint with correct headers
    $response = $this->postJson(route('payments.webhook'), [
        'event' => 'mock.payment.captured',
        'payload' => [
            'payment_id' => $payment->payment_id,
            'provider_payment_id' => 'mock_pay_12345',
            'method' => 'card',
        ],
    ], [
        'X-Mock-Signature' => 'mock_secret_webhook',
    ]);

    $response->assertStatus(200);
    expect($payment->fresh()->status)->toBe(PaymentStatus::Paid);
});

test('payment webhook rejects invalid signatures', function () {
    $response = $this->postJson(route('payments.webhook'), [
        'event' => 'mock.payment.captured',
        'payload' => [
            'payment_id' => 'some_payment_id',
        ],
    ], [
        'X-Mock-Signature' => 'wrong_signature_secret',
    ]);

    $response->assertStatus(400);
});
