<?php

declare(strict_types=1);

namespace App\Domains\User\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;

    public function updateProfile(User $user, array $data): bool;

    public function updatePassword(User $user, string $hashedPassword): bool;
}
