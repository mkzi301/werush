<?php

declare(strict_types=1);

namespace App\Policies;

use App\Domains\User\Models\Wishlist;
use App\Models\User;

class WishlistPolicy
{
    /**
     * Determine whether the user can view the wishlist item.
     */
    public function view(User $user, Wishlist $wishlist): bool
    {
        return $user->id === $wishlist->user_id;
    }

    /**
     * Determine whether the user can delete the wishlist item.
     */
    public function delete(User $user, Wishlist $wishlist): bool
    {
        return $user->id === $wishlist->user_id;
    }
}
