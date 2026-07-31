<?php

declare(strict_types=1);

namespace App\Domains\User\Repositories;

use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    public function updateProfile(User $user, array $data): bool
    {
        return $user->update(array_intersect_key($data, array_flip([
            'name',
            'phone',
        ])));
    }

    public function updatePassword(User $user, string $hashedPassword): bool
    {
        return $user->update([
            'password' => $hashedPassword,
        ]);
    }
}
