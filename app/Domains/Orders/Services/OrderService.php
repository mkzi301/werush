<?php

declare(strict_types=1);

namespace App\Domains\Orders\Services;

use App\Domains\Inventory\Services\InventoryService;
use App\Domains\Orders\Models\Order;
use App\Domains\Orders\Repositories\Contracts\OrderRepositoryInterface;
use App\Domains\Shop\Models\ProductVariant;
use App\Domains\Shop\Services\CartService;
use App\Domains\User\Models\Address;
use App\Models\User;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly CartService $cartService,
        private readonly InventoryService $inventoryService,
    ) {}

    /**
     * Get orders list for a customer.
     */
    public function getCustomerOrders(int $userId): Collection
    {
        return $this->orderRepository->getOrdersForUser($userId);
    }

    /**
     * Retrieve deep details of an order.
     */
    public function getOrderDetails(int $orderId): ?Order
    {
        return $this->orderRepository->findWithItems($orderId);
    }

    /**
     * Place an order from the user's shopping cart inside a DB transaction with stock locking & reservations.
     */
    public function placeOrderFromCart(User $user, int $addressId, PaymentMethod $paymentMethod, ?string $notes = null): Order
    {
        return DB::transaction(function () use ($user, $addressId, $paymentMethod, $notes) {
            $cartItems = $this->cartService->getItems($user->id);

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your shopping cart is empty.',
                ]);
            }

            $address = Address::where('user_id', $user->id)->find($addressId);
            if (! $address) {
                throw ValidationException::withMessages([
                    'address_id' => 'Please select a valid shipping address.',
                ]);
            }

            $orderItemsData = [];
            $reservations = [];

            // Reserve inventory with row-level locks
            foreach ($cartItems as $item) {
                $variant = $item->variant;

                if (! $variant->is_active || ! $variant->product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => "Product '{$variant->product->name} ({$variant->name})' is no longer active.",
                    ]);
                }

                if (! $variant->hasAvailableStock($item->quantity)) {
                    throw ValidationException::withMessages([
                        'cart' => "Only {$variant->available_stock} units available for '{$variant->product->name} ({$variant->name})'. Please adjust quantity.",
                    ]);
                }

                // Create reservation
                $reservation = $this->inventoryService->reserveInventory(
                    $variant->id,
                    $item->quantity,
                    $user->id,
                    session()->getId()
                );
                $reservations[] = $reservation;

                $unitPrice = (float) ($variant->price ?? $variant->product->sale_price ?? $variant->product->base_price);
                $subtotal = $unitPrice * $item->quantity;

                $orderItemsData[] = [
                    'product_id'   => $variant->product_id,
                    'variant_id'   => $variant->id,
                    'product_name' => $variant->product->name,
                    'variant_name' => $variant->name,
                    'sku'          => $variant->sku,
                    'unit_price'   => $unitPrice,
                    'quantity'     => $item->quantity,
                    'subtotal'     => $subtotal,
                ];
            }

            // Calculate totals
            $totals = $this->cartService->calculateTotals($user->id);

            // Prepare order structure
            $orderData = [
                'order_number'     => $this->generateOrderNumber(),
                'user_id'          => $user->id,
                'address_id'       => $address->id,
                'address_snapshot' => $address->toArray(),
                'subtotal'         => $totals['subtotal'],
                'discount_amount'  => $totals['discount'],
                'shipping_amount'  => $totals['shipping'],
                'tax_amount'       => $totals['tax'],
                'total'            => $totals['grand_total'],
                'payment_method'   => $paymentMethod,
                'payment_status'   => PaymentStatus::Pending,
                'status'           => OrderStatus::Pending,
                'notes'            => $notes,
            ];

            // Create order in DB
            $order = $this->orderRepository->createOrder($orderData, $orderItemsData);

            // Confirm all reservations
            foreach ($reservations as $reservation) {
                $this->inventoryService->confirmReservation($reservation->id, $order->id);
            }

            // Clear shopping cart
            $this->cartService->clear($user->id);

            return $order;
        });
    }

    /**
     * Place order using Buy Now (direct checkout bypassing cart).
     */
    public function placeDirectOrder(User $user, int $variantId, int $quantity, int $addressId, PaymentMethod $paymentMethod, ?string $notes = null): Order
    {
        return DB::transaction(function () use ($user, $variantId, $quantity, $addressId, $paymentMethod, $notes) {
            $variant = ProductVariant::with('product')->find($variantId);
            if (! $variant) {
                throw ValidationException::withMessages([
                    'variant_id' => 'Fragrance variant does not exist.',
                ]);
            }

            if (! $variant->is_active || ! $variant->product->is_active) {
                throw ValidationException::withMessages([
                    'variant_id' => 'This product is no longer active.',
                ]);
            }

            if (! $variant->hasAvailableStock($quantity)) {
                throw ValidationException::withMessages([
                    'quantity' => "Insufficient stock. Only {$variant->available_stock} units left.",
                ]);
            }

            $address = Address::where('user_id', $user->id)->find($addressId);
            if (! $address) {
                throw ValidationException::withMessages([
                    'address_id' => 'Please select a valid shipping address.',
                ]);
            }

            // Reserve inventory
            $reservation = $this->inventoryService->reserveInventory($variantId, $quantity, $user->id, session()->getId());

            $unitPrice = (float) ($variant->price ?? $variant->product->sale_price ?? $variant->product->base_price);
            $subtotal = $unitPrice * $quantity;

            $discount = 0.00;
            $tax = round(($subtotal - $discount) * 0.18, 2);
            $shipping = ($subtotal >= 5000) ? 0.00 : 250.00;
            $grandTotal = $subtotal - $discount + $tax + $shipping;

            $orderItemsData = [[
                'product_id'   => $variant->product_id,
                'variant_id'   => $variant->id,
                'product_name' => $variant->product->name,
                'variant_name' => $variant->name,
                'sku'          => $variant->sku,
                'unit_price'   => $unitPrice,
                'quantity'     => $quantity,
                'subtotal'     => $subtotal,
            ]];

            $orderData = [
                'order_number'     => $this->generateOrderNumber(),
                'user_id'          => $user->id,
                'address_id'       => $address->id,
                'address_snapshot' => $address->toArray(),
                'subtotal'         => $subtotal,
                'discount_amount'  => $discount,
                'shipping_amount'  => $shipping,
                'tax_amount'       => $tax,
                'total'            => $grandTotal,
                'payment_method'   => $paymentMethod,
                'payment_status'   => PaymentStatus::Pending,
                'status'           => OrderStatus::Pending,
                'notes'            => $notes,
            ];

            $order = $this->orderRepository->createOrder($orderData, $orderItemsData);

            // Confirm reservation
            $this->inventoryService->confirmReservation($reservation->id, $order->id);

            return $order;
        });
    }

    /**
     * Retrieve all orders for administrative panel.
     */
    public function getAllOrdersForAdmin(): Collection
    {
        return $this->orderRepository->getAllWithDetails();
    }

    /**
     * Generate a unique order number (e.g. WR-2026-X8Y7Z2).
     */
    private function generateOrderNumber(): string
    {
        do {
            $number = 'WR-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
