<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@werush.com'],
            [
                'name'              => 'WeRush Admin',
                'email'             => 'admin@werush.com',
                'password'          => Hash::make('Admin@WeRush2025!'),
                'role'              => UserRole::Admin->value,
                'phone'             => '+91-9000000000',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
