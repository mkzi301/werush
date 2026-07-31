<?php

declare(strict_types=1);

use App\Models\User;
use App\Enums\UserStatus;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductVariant;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

// Helper to seed products for cart tests
function seedTestProduct() {
    $category = Category::create(['name' => 'Oud', 'slug' => 'oud']);
    $brand = Brand::create(['name' => 'WeRush', 'slug' => 'werush']);
    $product = Product::create([
        'category_id' => $category->id,
        'brand_id'    => $brand->id,
        'name'        => 'Imperial Oud',
        'slug'        => 'imperial-oud',
        'sku'         => 'WR-IMP-OUD',
        'base_price'  => 8500.00,
        'is_active'   => true,
    ]);
    return ProductVariant::create([
        'product_id' => $product->id,
        'name'       => '100ml',
        'sku'        => 'WR-IMP-OUD-100',
        'price'      => 8500.00,
        'stock'      => 50,
        'is_active'  => true,
    ]);
}

test('custom email templates render luxury branding elements', function () {
    $viewVerify = view('emails.verify-email', [
        'name' => 'Alexander',
        'url' => 'http://127.0.0.1:8000/verify/1/2',
    ])->render();

    expect($viewVerify)->toContain('WeRush')
        ->toContain('Luxury Fragrance House')
        ->toContain('Verify My Email')
        ->toContain('support@werush.com');

    $viewReset = view('emails.reset-password', [
        'name' => 'Alexander',
        'url' => 'http://127.0.0.1:8000/reset-password/abc',
    ])->render();

    expect($viewReset)->toContain('WeRush')
        ->toContain('Luxury Fragrance House')
        ->toContain('Reset Password')
        ->toContain('support@werush.com');
});

test('guest can access cart endpoints and manage items in session', function () {
    $variant = seedTestProduct();

    // 1. Add to cart
    $responseAdd = $this->postJson(route('shop.cart.store'), [
        'product_variant_id' => $variant->id,
        'quantity'           => 2,
    ]);

    $responseAdd->assertStatus(200);
    $responseAdd->assertJsonPath('message', 'Fragrance added to cart successfully.');

    // 2. Fetch guest cart
    $responseIndex = $this->getJson(route('shop.cart.index'));
    $responseIndex->assertStatus(200);
    $responseIndex->assertJsonCount(1, 'items');
    $responseIndex->assertJsonPath('items.0.quantity', 2);
    $responseIndex->assertJsonPath('items.0.price', 8500);

    // 3. Update guest cart
    $responseUpdate = $this->postJson(route('shop.cart.update', $variant->id), [
        'quantity' => 5,
    ]);
    $responseUpdate->assertStatus(200);

    $responseIndex2 = $this->getJson(route('shop.cart.index'));
    $responseIndex2->assertJsonPath('items.0.quantity', 5);

    // 4. Remove guest cart item
    $responseRemove = $this->postJson(route('shop.cart.destroy', $variant->id));
    $responseRemove->assertStatus(200);

    $responseIndex3 = $this->getJson(route('shop.cart.index'));
    $responseIndex3->assertJsonCount(0, 'items');
});

test('session cart items merge into customer database cart on login', function () {
    $variant = seedTestProduct();

    // Add item to guest session
    $this->postJson(route('shop.cart.store'), [
        'product_variant_id' => $variant->id,
        'quantity'           => 3,
    ]);

    // Create user and log them in
    $user = User::factory()->create([
        'status'            => UserStatus::Active->value,
        'email_verified_at' => now(),
        'password'          => Hash::make('LuxuryPassword123!'),
    ]);

    $response = $this->post('/login', [
        'email'    => $user->email,
        'password' => 'LuxuryPassword123!',
    ]);

    $response->assertRedirect(route('dashboard'));

    // Assert that the item was successfully migrated to database cart
    $this->assertDatabaseHas('cart_items', [
        'user_id'            => $user->id,
        'product_variant_id' => $variant->id,
        'quantity'           => 3,
    ]);

    // Assert that guest session cart was cleared
    expect(session()->get('cart'))->toBeNull();
});

test('registered user controller handles mail connection exceptions gracefully', function () {
    // Mock the Event Dispatcher to throw an exception when sending verification notification
    Event::listen(Registered::class, function () {
        throw new \Symfony\Component\Mailer\Exception\TransportException('SMTP Connection timed out.');
    });

    $response = $this->post('/register', [
        'name'                  => 'Marcus Aurelius',
        'email'                 => 'marcus.aurelius@werush.com',
        'phone'                 => '+919999988888',
        'password'              => 'LuxuryPerfume123!',
        'password_confirmation' => 'LuxuryPerfume123!',
        'terms'                 => 'on',
    ]);

    // The user registration should succeed, log the user in, and redirect with a warning instead of a 500 error
    $response->assertRedirect(route('verification.notice'));
    $response->assertSessionHas('warning');

    $this->assertDatabaseHas('users', [
        'email' => 'marcus.aurelius@werush.com',
    ]);
    expect(auth()->check())->toBeTrue();
});

test('resend verification handles mail transport exceptions gracefully', function () {
    $user = User::factory()->create([
        'status'            => UserStatus::Inactive->value,
        'email_verified_at' => null,
    ]);

    // Mock sendEmailVerificationNotification to fail
    $user = Mockery::mock($user)->makePartial();
    $user->shouldReceive('sendEmailVerificationNotification')
        ->andThrow(new \Symfony\Component\Mailer\Exception\TransportException('Mail authentication failed.'));

    $this->actingAs($user);

    $response = $this->post(route('verification.send'));
    $response->assertSessionHas('error');
});

test('password reset link controller handles mail exceptions gracefully', function () {
    // Create user
    $user = User::factory()->create();

    // Mock Password Broker to throw error when sending mail
    Password::shouldReceive('sendResetLink')
        ->andThrow(new \Symfony\Component\Mailer\Exception\TransportException('SMTP Server unavailable.'));

    $response = $this->post('/forgot-password', [
        'email' => $user->email,
    ]);

    $response->assertSessionHasErrors(['email']);
});
