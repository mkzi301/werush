<?php

declare(strict_types=1);

use App\Models\User;
use App\Enums\UserRole;

test('customer cannot access admin dashboard', function () {
    $customer = User::factory()->create([
        'role' => UserRole::Customer,
    ]);

    $response = $this->actingAs($customer)->get('/admin');

    $response->assertStatus(403);
});

test('admin can access admin dashboard', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Admin,
    ]);

    $response = $this->actingAs($admin)->get('/admin');

    $response->assertStatus(200);
});

test('guest cannot access admin dashboard', function () {
    $response = $this->get('/admin');

    $response->assertRedirect(route('login'));
});

test('inactive customer is logged out by active check middleware', function () {
    $inactiveCustomer = User::factory()->create([
        'role'      => UserRole::Customer,
        'is_active' => false,
    ]);

    $response = $this->actingAs($inactiveCustomer)->get('/dashboard');

    $this->assertGuest();
    $response->assertRedirect(route('login'));
});
