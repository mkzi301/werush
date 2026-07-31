<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

class InventoryPolicy
{
    /**
     * Determine whether the user can view inventory dashboard & history.
     */
    public function view(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can adjust stock quantities.
     */
    public function adjust(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can manually release reservations.
     */
    public function releaseReservation(User $user): bool
    {
        return $user->isAdmin();
    }
}
