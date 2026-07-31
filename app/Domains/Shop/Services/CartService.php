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
        $subtotal = 0.00;

        foreach ($items as $item) {
            $variantPrice = $item->variant->price ?? $item->variant->product->sale_price ?? $item->variant->product->base_price;
            $subtotal += ((float) $variantPrice) * $item->quantity;
        }

        $discount = 0.00; // Phase 1 default discount is 0
        $taxRate = 0.18; // 18% standard GST for luxury goods
        $tax = round(($subtotal - $discount) * $taxRate, 2);

        // Standard shipping is 250, free for subtotals >= 5000
        $shipping = 0.00;
        if ($subtotal > 0 && $subtotal < 5000) {
            $shipping = 250.00;
        }

        $grandTotal = $subtotal - $discount + $tax + $shipping;

        return [
            'subtotal'    => round($subtotal, 2),
            'discount'    => round($discount, 2),
            'tax'         => round($tax, 2),
            'shipping'    => round($shipping, 2),
            'grand_total' => round($grandTotal, 2),
        ];
    }
}
