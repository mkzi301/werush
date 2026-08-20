<?php

declare(strict_types=1);

namespace App\Domains\Shop\Services;

use App\Domains\Shop\Models\CartItem;
use App\Domains\Shop\Models\ProductVariant;
use App\Domains\Shop\Repositories\Contracts\CartRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function __construct(
        private readonly CartRepositoryInterface $cartRepository,
    ) {}

    public function getItems(int $userId): Collection
    {
        return $this->cartRepository->getItemsForUser($userId);
    }

    public function add(int $userId, int $variantId, int $quantity = 1): CartItem
    {
        $variant = ProductVariant::with('product')->find($variantId);

        if (! $variant) {
            throw ValidationException::withMessages([
                'variant_id' => 'Selected fragrance variant does not exist.',
            ]);
        }

        if (! $variant->is_active || ! $variant->product->is_active) {
            throw ValidationException::withMessages([
                'variant_id' => 'Selected fragrance is currently unavailable.',
            ]);
        }

        if ($variant->stock < $quantity) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$variant->stock} units are available in stock.",
            ]);
        }

        return $this->cartRepository->addItem($userId, $variantId, $quantity);
    }

    public function update(int $userId, int $variantId, int $quantity): bool
    {
        $variant = ProductVariant::find($variantId);

        if (! $variant) {
            throw ValidationException::withMessages([
                'variant_id' => 'Fragrance variant not found.',
            ]);
        }

        if ($quantity > 0 && $variant->stock < $quantity) {
            throw ValidationException::withMessages([
                'quantity' => "Cannot request {$quantity} units. Only {$variant->stock} in stock.",
            ]);
        }

        return $this->cartRepository->updateQuantity($userId, $variantId, $quantity);
    }

    public function remove(int $userId, int $variantId): bool
    {
        return $this->cartRepository->removeItem($userId, $variantId);
    }

    public function clear(int $userId): bool
    {
        return $this->cartRepository->clearCart($userId);
    }

    /**
     * Compute subtotal, discount, tax, shipping, and grand total for a user.
     */
    public function calculateTotals(int $userId): array
    {
        $items = $this->getItems($userId);
        return app(PricingService::class)->calculateTotals($items);
    }
}
