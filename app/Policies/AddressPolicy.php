<?php

declare(strict_types=1);

namespace App\Policies;

use App\Domains\User\Models\Address;
use App\Models\User;

class AddressPolicy
{
    /**
     * Determine whether the user can view the address.
     */
    public function view(User $user, Address $address): bool
    {
        return $user->id === $address->user_id;
    }

    /**
     * Determine whether the user can delete the address.
     */
    public function delete(User $user, Address $address): bool
    {
        return $user->id === $address->user_id;
    }
}
