<?php

declare(strict_types=1);

namespace App\Domains\Shop\Repositories;

use App\Domains\Shop\Models\CartItem;
use App\Domains\Shop\Repositories\Contracts\CartRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CartRepository implements CartRepositoryInterface
{
    public function getItemsForUser(int $userId): Collection
    {
        return CartItem::where('user_id', $userId)
            ->with(['variant.product.brand', 'variant.product.images'])
            ->get();
    }

    public function addItem(int $userId, int $variantId, int $quantity): CartItem
    {
        $item = CartItem::where('user_id', $userId)
            ->where('product_variant_id', $variantId)
            ->first();

        if ($item) {
            $item->increment('quantity', $quantity);
            return $item;
        }

        return CartItem::create([
            'user_id'            => $userId,
            'product_variant_id' => $variantId,
            'quantity'           => $quantity,
        ]);
    }

    public function updateQuantity(int $userId, int $variantId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return $this->removeItem($userId, $variantId);
        }

        return (bool) CartItem::where('user_id', $userId)
            ->where('product_variant_id', $variantId)
            ->update(['quantity' => $quantity]);
    }

    public function removeItem(int $userId, int $variantId): bool
    {
        return (bool) CartItem::where('user_id', $userId)
            ->where('product_variant_id', $variantId)
            ->delete();
    }

    public function clearCart(int $userId): bool
    {
        return (bool) CartItem::where('user_id', $userId)->delete();
    }
}
