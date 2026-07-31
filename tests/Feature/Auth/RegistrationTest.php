<?php

declare(strict_types=1);

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register with valid details', function () {
    $response = $this->post('/register', [
        'name'                  => 'Test Customer',
        'email'                 => 'customer@example.com',
        'phone'                 => '+919876543210',
        'password'              => 'LuxuryPerfume123!',
        'password_confirmation' => 'LuxuryPerfume123!',
        'terms'                 => 'on',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('verification.notice'));

    $this->assertDatabaseHas('users', [
        'email' => 'customer@example.com',
        'phone' => '+919876543210',
    ]);
});

test('duplicate email is rejected during registration', function () {
    User::factory()->create([
        'email' => 'duplicate@example.com',
        'phone' => '+919876543211',
    ]);

    $response = $this->post('/register', [
        'name'                  => 'Test Customer 2',
        'email'                 => 'duplicate@example.com',
        'phone'                 => '+919876543212',
        'password'              => 'LuxuryPerfume123!',
        'password_confirmation' => 'LuxuryPerfume123!',
        'terms'                 => 'on',
    ]);

    $response->assertSessionHasErrors(['email']);
    $this->assertGuest();
});

test('password validation rules are enforced', function () {
    // Test too short password
    $response = $this->post('/register', [
        'name'                  => 'Test Customer',
        'email'                 => 'short@example.com',
        'phone'                 => '+919876543210',
        'password'              => 'short',
        'password_confirmation' => 'short',
        'terms'                 => 'on',
    ]);

    $response->assertSessionHasErrors(['password']);

    // Test mismatched confirmation
    $response2 = $this->post('/register', [
        'name'                  => 'Test Customer',
        'email'                 => 'mismatch@example.com',
        'phone'                 => '+919876543210',
        'password'              => 'LuxuryPerfume123!',
        'password_confirmation' => 'differentpassword',
        'terms'                 => 'on',
    ]);

    $response2->assertSessionHasErrors(['password']);
    $this->assertGuest();
});
