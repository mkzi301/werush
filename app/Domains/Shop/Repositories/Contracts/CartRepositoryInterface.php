<?php

declare(strict_types=1);

namespace App\Domains\Shop\Repositories\Contracts;

use App\Domains\Shop\Models\CartItem;
use Illuminate\Database\Eloquent\Collection;

interface CartRepositoryInterface
{
    public function getItemsForUser(int $userId): Collection;

    public function addItem(int $userId, int $variantId, int $quantity): CartItem;

    public function updateQuantity(int $userId, int $variantId, int $quantity): bool;

    public function removeItem(int $userId, int $variantId): bool;

    public function clearCart(int $userId): bool;
}
