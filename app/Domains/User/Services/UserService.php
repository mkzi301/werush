<?php

declare(strict_types=1);

namespace App\Domains\User\Services;

use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function getUserById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    public function updateProfile(User $user, array $data): bool
    {
        // Execute profile update
        return $this->userRepository->updateProfile($user, $data);
    }

    public function updatePassword(User $user, string $plainPassword): bool
    {
        // Hash password before saving
        $hashed = Hash::make($plainPassword);

        return $this->userRepository->updatePassword($user, $hashed);
    }
}
