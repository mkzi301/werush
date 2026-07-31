<?php

declare(strict_types=1);

use App\Domains\Orders\Models\Order;
use App\Domains\Orders\Models\OrderItem;
use App\Domains\Reviews\Models\Review;
use App\Domains\Reviews\Models\ReviewImage;
use App\Domains\Reviews\Models\ReviewReport;
use App\Domains\Reviews\Models\ReviewVote;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductVariant;
use App\Enums\OrderStatus;
use App\Enums\ReportReason;
use App\Enums\ReviewStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->category = Category::create(['name' => 'Exquisite Parfums', 'slug' => 'exquisite-parfums']);
    $this->brand    = Brand::create(['name' => 'WeRush Maison', 'slug' => 'werush-maison']);

    $this->product = Product::create([
        'category_id' => $this->category->id,
        'brand_id'    => $this->brand->id,
        'name'        => 'Oud Royal Absolute',
        'slug'        => 'oud-royal-absolute',
        'sku'         => 'OUD-ROYAL-01',
        'base_price'  => 350.00,
        'stock'       => 20,
        'is_active'   => true,
    ]);

    $this->variant = ProductVariant::create([
        'product_id'     => $this->product->id,
        'name'           => '100ml EDP',
        'sku'            => 'OUD-ROYAL-01-100',
        'price'          => 350.00,
        'stock'          => 20,
        'stock_quantity' => 20,
        'is_active'      => true,
    ]);

    $this->customer = User::create([
        'name'              => 'Lady Eleanor',
        'email'             => 'eleanor@werush.test',
        'password'          => bcrypt('password123'),
        'role'              => UserRole::Customer,
        'status'            => \App\Enums\UserStatus::Active,
        'email_verified_at' => now(),
        'is_active'         => true,
    ]);

    $this->admin = User::create([
        'name'              => 'Master Perfumer',
        'email'             => 'admin@werush.test',
        'password'          => bcrypt('password123'),
        'role'              => UserRole::Admin,
        'status'            => \App\Enums\UserStatus::Active,
        'email_verified_at' => now(),
        'is_active'         => true,
    ]);
});

test('non-buyers cannot submit a product review', function () {
    $response = $this->actingAs($this->customer)->post("/products/{$this->product->id}/reviews", [
        'rating'  => 5,
        'title'   => 'Smells divine!',
        'comment' => 'This is a long review description about the sillage and longevity of the perfume.',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasErrors(['product']);
});

test('verified buyer with a delivered order can submit a review with images', function () {
    $order = Order::create([
        'user_id'          => $this->customer->id,
        'order_number'     => 'WR-REV-001',
        'subtotal'         => 350.00,
        'total'            => 350.00,
        'status'           => OrderStatus::Delivered->value,
        'payment_method'   => \App\Enums\PaymentMethod::CashOnDelivery->value,
        'payment_status'   => \App\Enums\PaymentStatus::Paid->value,
        'address_snapshot' => ['recipient_name' => 'Lady Eleanor', 'line1' => 'Highland Estate', 'city' => 'London', 'country' => 'UK'],
    ]);

    OrderItem::create([
        'order_id'     => $order->id,
        'product_id'   => $this->product->id,
        'variant_id'   => $this->variant->id,
        'product_name' => $this->product->name,
        'variant_name' => $this->variant->name,
        'sku'          => $this->variant->sku,
        'unit_price'   => 350.00,
        'quantity'     => 1,
        'subtotal'     => 350.00,
    ]);

    $file = UploadedFile::fake()->image('bottle.jpg', 800, 600);

    $response = $this->actingAs($this->customer)->postJson("/products/{$this->product->id}/reviews", [
        'rating'  => 5,
        'title'   => 'Unmatched Opulence',
        'comment' => 'The opening notes of bergamot and pink pepper transition seamlessly into deep rose and oud.',
        'images'  => [$file],
    ]);

    $response->assertStatus(200);

    $this->assertDatabaseHas('reviews', [
        'user_id'              => $this->customer->id,
        'product_id'           => $this->product->id,
        'rating'               => 5,
        'title'                => 'Unmatched Opulence',
        'is_verified_purchase' => true,
        'status'               => ReviewStatus::Pending->value,
    ]);

    $review = Review::where('user_id', $this->customer->id)->first();
    expect($review->images)->toHaveCount(1);
    Storage::disk('public')->assertExists($review->images->first()->image_path);
});

test('duplicate review for same product is blocked', function () {
    $order = Order::create([
        'user_id'          => $this->customer->id,
        'order_number'     => 'WR-REV-002',
        'subtotal'         => 350.00,
        'total'            => 350.00,
        'status'           => OrderStatus::Delivered->value,
        'payment_method'   => \App\Enums\PaymentMethod::CashOnDelivery->value,
        'payment_status'   => \App\Enums\PaymentStatus::Paid->value,
        'address_snapshot' => ['recipient_name' => 'Lady Eleanor', 'line1' => 'Highland Estate', 'city' => 'London', 'country' => 'UK'],
    ]);

    OrderItem::create([
        'order_id'     => $order->id,
        'product_id'   => $this->product->id,
        'variant_id'   => $this->variant->id,
        'product_name' => $this->product->name,
        'variant_name' => $this->variant->name,
        'sku'          => $this->variant->sku,
        'unit_price'   => 350.00,
        'quantity'     => 1,
        'subtotal'     => 350.00,
    ]);

    Review::create([
        'user_id'              => $this->customer->id,
        'product_id'           => $this->product->id,
        'order_id'             => $order->id,
        'rating'               => 5,
        'title'                => 'Initial Review',
        'comment'              => 'First review text that is long enough to pass validation.',
        'is_verified_purchase' => true,
        'status'               => ReviewStatus::Approved->value,
    ]);

    $response = $this->actingAs($this->customer)->post("/products/{$this->product->id}/reviews", [
        'rating'  => 4,
        'title'   => 'Second Review',
        'comment' => 'This is a second attempt to write a review for the same fragrance.',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasErrors(['product']);
});

test('admin can approve review and product average rating is updated', function () {
    $order = Order::create([
        'user_id'          => $this->customer->id,
        'order_number'     => 'WR-REV-003',
        'subtotal'         => 350.00,
        'total'            => 350.00,
        'status'           => OrderStatus::Delivered->value,
        'payment_method'   => \App\Enums\PaymentMethod::CashOnDelivery->value,
        'payment_status'   => \App\Enums\PaymentStatus::Paid->value,
        'address_snapshot' => ['recipient_name' => 'Lady Eleanor', 'line1' => 'Highland Estate', 'city' => 'London', 'country' => 'UK'],
    ]);

    $review = Review::create([
        'user_id'              => $this->customer->id,
        'product_id'           => $this->product->id,
        'order_id'             => $order->id,
        'rating'               => 5,
        'title'                => 'Magnificent Scent',
        'comment'              => 'This is an outstanding perfume with phenomenal sillage.',
        'is_verified_purchase' => true,
        'status'               => ReviewStatus::Pending->value,
    ]);

    $response = $this->actingAs($this->admin)->post("/admin/reviews/{$review->id}/approve");
    $response->assertRedirect();

    expect($review->fresh()->status)->toBe(ReviewStatus::Approved);
    expect((float) $this->product->fresh()->average_rating)->toBe(5.00);
    expect((int) $this->product->fresh()->review_count)->toBe(1);
});

test('customer can vote helpful on review but cannot vote on own review', function () {
    $reviewer = User::create([
        'name'              => 'Lord Byron',
        'email'             => 'byron@werush.test',
        'password'          => bcrypt('password123'),
        'role'              => UserRole::Customer,
        'status'            => \App\Enums\UserStatus::Active,
        'email_verified_at' => now(),
        'is_active'         => true,
    ]);

    $review = Review::create([
        'user_id'              => $reviewer->id,
        'product_id'           => $this->product->id,
        'rating'               => 5,
        'title'                => 'Poetic Aroma',
        'comment'              => 'Enchanting fragrance notes of smoked woods and sweet honey.',
        'is_verified_purchase' => true,
        'status'               => ReviewStatus::Approved->value,
    ]);

    // Self vote should be blocked by policy
    $selfVoteResponse = $this->actingAs($reviewer)->postJson("/reviews/{$review->id}/vote", [
        'is_helpful' => true,
    ]);
    $selfVoteResponse->assertStatus(403);

    // Other customer vote succeeds
    $voter = $this->customer;
    $voteResponse = $this->actingAs($voter)->postJson("/reviews/{$review->id}/vote", [
        'is_helpful' => true,
    ]);
    $voteResponse->assertStatus(200);
    expect($review->fresh()->helpful_count)->toBe(1);
});

test('customer can report an inappropriate review', function () {
    $reviewer = User::create([
        'name'              => 'Suspicious User',
        'email'             => 'spam@werush.test',
        'password'          => bcrypt('password123'),
        'role'              => UserRole::Customer,
        'status'            => \App\Enums\UserStatus::Active,
        'email_verified_at' => now(),
        'is_active'         => true,
    ]);

    $review = Review::create([
        'user_id'              => $reviewer->id,
        'product_id'           => $this->product->id,
        'rating'               => 1,
        'title'                => 'Spam Title',
        'comment'              => 'Visit cheap-perfumes-online.com for discounts and free coupons.',
        'is_verified_purchase' => false,
        'status'               => ReviewStatus::Approved->value,
    ]);

    $response = $this->actingAs($this->customer)->postJson("/reviews/{$review->id}/report", [
        'reason'  => ReportReason::Spam->value,
        'details' => 'Promotes external spam website.',
    ]);

    $response->assertStatus(200);

    $this->assertDatabaseHas('review_reports', [
        'review_id' => $review->id,
        'user_id'   => $this->customer->id,
        'reason'    => ReportReason::Spam->value,
    ]);
});
