<?php

declare(strict_types=1);

namespace App\Domains\Shop\Services;

use App\Domains\Shop\Models\ProductVariant;
use App\Domains\Shop\Models\CartItem;

class PricingService
{
    /**
     * Resolve the unit price for a given variant.
     */
    public function resolveUnitPrice(ProductVariant $variant): float
    {
        return (float) ($variant->price ?? $variant->product->sale_price ?? $variant->product->base_price);
    }

    /**
     * Resolve the tax rate for a given variant.
     */
    public function resolveTaxRate(ProductVariant $variant): float
    {
        return (float) ($variant->product->tax_rate ?? 18.00);
    }

    /**
     * Calculate item-level details (unit price, subtotal, tax rate, tax amount).
     */
    public function calculateItemDetails(ProductVariant $variant, int $quantity): array
    {
        $unitPrice = $this->resolveUnitPrice($variant);
        $subtotal = $unitPrice * $quantity;
        $taxRate = $this->resolveTaxRate($variant);
        $taxAmount = round($subtotal * ($taxRate / 100), 2);

        return [
            'unit_price' => $unitPrice,
            'subtotal'   => $subtotal,
            'tax_rate'   => $taxRate,
            'tax_amount' => $taxAmount,
        ];
    }

    /**
     * Calculate checkout totals for an array/collection of items.
     * Items must contain 'variant' (ProductVariant) and 'quantity' (int).
     */
    public function calculateTotals(iterable $items): array
    {
        $subtotal = 0.00;
        $taxTotal = 0.00;

        foreach ($items as $item) {
            $variant = $item instanceof CartItem ? $item->variant : $item['variant'];
            $quantity = $item instanceof CartItem ? $item->quantity : $item['quantity'];

            $details = $this->calculateItemDetails($variant, $quantity);
            $subtotal += $details['subtotal'];
            $taxTotal += $details['tax_amount'];
        }

        $discount = 0.00;

        // Shipping: Standard shipping is 250, free for subtotals >= 5000
        $shipping = 0.00;
        if ($subtotal > 0 && $subtotal < 5000) {
            $shipping = 250.00;
        }

        $grandTotal = $subtotal - $discount + $taxTotal + $shipping;

        return [
            'subtotal'    => round($subtotal, 2),
            'discount'    => round($discount, 2),
            'tax'         => round($taxTotal, 2),
            'shipping'    => round($shipping, 2),
            'grand_total' => round($grandTotal, 2),
        ];
    }
}
