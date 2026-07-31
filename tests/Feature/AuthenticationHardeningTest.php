<?php

declare(strict_types=1);

use App\Models\User;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\ActivityLog;
use App\Domains\User\Models\Address;
use App\Domains\Orders\Models\Order;
use App\Domains\Shop\Models\CartItem;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

beforeEach(function () {
    // Refresh the rate limiter
    RateLimiter::clear('test-user@werush.com|127.0.0.1');
});

// =========================================================================
// 1. CUSTOMER REGISTRATION TESTS
// =========================================================================

test('customer registration validates rules, trims input, and normalizes email', function () {
    $response = $this->post('/register', [
        'name'                  => '  Marcus Aurelius  ',
        'email'                 => 'MARCUS.AURELIUS@werush.com',
        'phone'                 => '  +91 99999 88888  ',
        'password'              => 'LuxuryPerfume123!',
        'password_confirmation' => 'LuxuryPerfume123!',
        'terms'                 => '1',
    ]);

    $response->assertRedirect(route('verification.notice'));

    $this->assertDatabaseHas('users', [
        'email'     => 'marcus.aurelius@werush.com',
        'phone'     => '+91 99999 88888',
        'name'      => 'Marcus Aurelius',
        'status'    => UserStatus::Inactive->value, // Pending email verification
        'is_active' => true,
    ]);

    // Check activity log was written
    $user = User::where('email', 'marcus.aurelius@werush.com')->first();
    $this->assertDatabaseHas('activity_logs', [
        'user_id' => $user->id,
        'action'  => 'registration',
    ]);
});

test('customer registration fails on duplicate email or phone', function () {
    User::factory()->create([
        'email' => 'existing@werush.com',
        'phone' => '+911111111111',
    ]);

    $response = $this->post('/register', [
        'name'                  => 'Another User',
        'email'                 => 'existing@werush.com',
        'phone'                 => '+912222222222',
        'password'              => 'Perfume123!',
        'password_confirmation' => 'Perfume123!',
        'terms'                 => '1',
    ]);

    $response->assertSessionHasErrors(['email']);

    $response2 = $this->post('/register', [
        'name'                  => 'Another User',
        'email'                 => 'new@werush.com',
        'phone'                 => '+911111111111',
        'password'              => 'Perfume123!',
        'password_confirmation' => 'Perfume123!',
        'terms'                 => '1',
    ]);

    $response2->assertSessionHasErrors(['phone']);
});

test('customer registration password validation requirements', function () {
    // Missing symbol and numbers
    $response = $this->post('/register', [
        'name'                  => 'User',
        'email'                 => 'user@werush.com',
        'phone'                 => '+919999988888',
        'password'              => 'simplepwd',
        'password_confirmation' => 'simplepwd',
        'terms'                 => '1',
    ]);

    $response->assertSessionHasErrors(['password']);
});

// =========================================================================
// 2. EMAIL VERIFICATION & STATUS ACCESS TESTS
// =========================================================================

test('unverified users are blocked from shop actions', function () {
    $user = User::factory()->create([
        'status'            => UserStatus::Inactive->value,
        'email_verified_at' => null,
    ]);

    // Attempt to access Wishlist
    $responseWish = $this->actingAs($user)->get('/wishlist');
    $responseWish->assertRedirect(route('verification.notice'));

    // Attempt to access Checkout
    $responseCheck = $this->actingAs($user)->get('/checkout');
    $responseCheck->assertRedirect(route('verification.notice'));
});

// =========================================================================
// 3. LOGIN & STATUS LEVEL PROTECTION TESTS
// =========================================================================

test('suspended users cannot login', function () {
    $suspendedUser = User::factory()->create([
        'password'  => Hash::make('Perfume123!'),
        'status'    => UserStatus::Suspended->value,
        'is_active' => false,
    ]);

    $response = $this->post('/login', [
        'email'    => $suspendedUser->email,
        'password' => 'Perfume123!',
    ]);

    $response->assertSessionHasErrors(['email']);
    $this->assertFalse(Auth::check());
});

test('soft-deleted users cannot login', function () {
    $deletedUser = User::factory()->create([
        'password'   => Hash::make('Perfume123!'),
        'status'     => UserStatus::Deleted->value,
        'deleted_at' => now(),
    ]);

    $response = $this->post('/login', [
        'email'    => $deletedUser->email,
        'password' => 'Perfume123!',
    ]);

    $response->assertSessionHasErrors(['email']);
    $this->assertFalse(Auth::check());
});

// =========================================================================
// 4. RATE LIMITING TESTS
// =========================================================================

test('login throttle lockout triggers after 5 failed attempts', function () {
    $user = User::factory()->create([
        'email'    => 'test-user@werush.com',
        'password' => Hash::make('CorrectPassword123!'),
    ]);

    // Send 5 failed login attempts
    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', [
            'email'    => 'test-user@werush.com',
            'password' => 'WrongPassword',
        ]);
    }

    // Assert lockout validation message triggers on 6th attempt
    $response = $this->post('/login', [
        'email'    => 'test-user@werush.com',
        'password' => 'CorrectPassword123!',
    ]);

    $response->assertSessionHasErrors(['email']);
    
    $errors = session('errors')->get('email');
    expect($errors[0])->toContain('Too many login attempts');
});

// =========================================================================
// 5. SESSION SECURITY & DEVICE LOGOUT
// =========================================================================

test('session ID regenerates after login', function () {
    $user = User::factory()->create([
        'password'          => Hash::make('CorrectPassword123!'),
        'status'            => UserStatus::Active->value,
        'email_verified_at' => now(),
    ]);

    $initialSessionId = session()->getId();

    $response = $this->post('/login', [
        'email'    => $user->email,
        'password' => 'CorrectPassword123!',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertNotEquals($initialSessionId, session()->getId());
});

test('customer can terminate other device sessions', function () {
    $user = User::factory()->create([
        'password'          => Hash::make('CorrectPassword123!'),
        'status'            => UserStatus::Active->value,
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)->post('/profile/logout-others', [
        'current_password' => 'CorrectPassword123!',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();
    $this->assertTrue(Auth::check()); // Main device remains authenticated
});

// =========================================================================
// 6. ACCOUNT DELETION TESTS
// =========================================================================

test('customer can delete own account with soft-delete and logout', function () {
    $user = User::factory()->create([
        'password'          => Hash::make('CorrectPassword123!'),
        'status'            => UserStatus::Active->value,
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)->post('/profile/delete', [
        'confirm_password' => 'CorrectPassword123!',
    ]);

    $response->assertRedirect('/');
    
    // Assert status set to deleted and user soft deleted
    $user->refresh();
    expect($user->status)->toBe(UserStatus::Deleted);
    expect($user->trashed())->toBeTrue();
    
    // Assert logged out
    $this->assertFalse(Auth::check());
});

// =========================================================================
// 7. AUTHORIZATION POLICIES TESTS
// =========================================================================

test('customer cannot delete another user address', function () {
    $customer1 = User::factory()->create(['status' => UserStatus::Active->value]);
    $customer2 = User::factory()->create(['status' => UserStatus::Active->value]);

    $address = Address::create([
        'user_id'        => $customer2->id,
        'label'          => 'Office',
        'recipient_name' => 'Alexander',
        'phone'          => '+919999988888',
        'line1'          => 'Main street 1',
        'city'           => 'Delhi',
        'state'          => 'Delhi',
        'postal_code'    => '110001',
        'country'        => 'India',
        'is_default'     => true,
    ]);

    $response = $this->actingAs($customer1)->post("/addresses/{$address->id}/delete");

    $response->assertStatus(403); // Forbidden
    $this->assertDatabaseHas('addresses', ['id' => $address->id]);
});
