<?php

declare(strict_types=1);

namespace App\Policies;

use App\Domains\Shop\Models\CartItem;
use App\Models\User;

class CartPolicy
{
    /**
     * Determine whether the user can view the cart item.
     */
    public function view(User $user, CartItem $cartItem): bool
    {
        return $user->id === $cartItem->user_id;
    }

    /**
     * Determine whether the user can update the cart item.
     */
    public function update(User $user, CartItem $cartItem): bool
    {
        return $user->id === $cartItem->user_id;
    }

    /**
     * Determine whether the user can delete the cart item.
     */
    public function delete(User $user, CartItem $cartItem): bool
    {
        return $user->id === $cartItem->user_id;
    }
}
