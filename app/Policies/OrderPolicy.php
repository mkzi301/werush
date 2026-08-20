<?php

declare(strict_types=1);

namespace App\Policies;

use App\Domains\Orders\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine whether the user can view the order.
     */
    public function view(User $user, Order $order): bool
    {
        // Admin or the customer who placed the order can view it
        return $user->isAdmin() || $user->id === $order->user_id;
    }

    /**
     * Determine whether the user can print the invoice.
     */
    public function print(User $user, Order $order): bool
    {
        return $user->isAdmin() || $user->id === $order->user_id;
    }

    /**
     * Determine whether the user can cancel the order.
     */
    public function cancel(User $user, Order $order): bool
    {
        return $user->isAdmin() || $user->id === $order->user_id;
    }
}
