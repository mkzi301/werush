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
use App\Enums\Courier;
use App\Notifications\OrderStatusChangedNotification;
use App\Services\ActivityLoggerService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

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

                $pricingService = app(\App\Domains\Shop\Services\PricingService::class);
                $itemDetails = $pricingService->calculateItemDetails($variant, $item->quantity);

                $orderItemsData[] = [
                    'product_id'   => $variant->product_id,
                    'variant_id'   => $variant->id,
                    'product_name' => $variant->product->name,
                    'variant_name' => $variant->name,
                    'sku'          => $variant->sku,
                    'unit_price'   => $itemDetails['unit_price'],
                    'quantity'     => $item->quantity,
                    'subtotal'     => $itemDetails['subtotal'],
                    'tax_rate'     => $itemDetails['tax_rate'],
                    'tax_amount'   => $itemDetails['tax_amount'],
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

            // Create initial order history
            $order->histories()->create([
                'user_id'             => $user->id,
                'from_status'         => OrderStatus::Pending,
                'to_status'           => OrderStatus::Pending,
                'from_payment_status' => PaymentStatus::Pending,
                'to_payment_status'   => PaymentStatus::Pending,
                'notes'               => 'Order placed successfully from shopping cart.',
            ]);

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

            $pricingService = app(\App\Domains\Shop\Services\PricingService::class);
            $itemDetails = $pricingService->calculateItemDetails($variant, $quantity);
            $totals = $pricingService->calculateTotals([['variant' => $variant, 'quantity' => $quantity]]);

            $orderItemsData = [[
                'product_id'   => $variant->product_id,
                'variant_id'   => $variant->id,
                'product_name' => $variant->product->name,
                'variant_name' => $variant->name,
                'sku'          => $variant->sku,
                'unit_price'   => $itemDetails['unit_price'],
                'quantity'     => $quantity,
                'subtotal'     => $itemDetails['subtotal'],
                'tax_rate'     => $itemDetails['tax_rate'],
                'tax_amount'   => $itemDetails['tax_amount'],
            ]];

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

            $order = $this->orderRepository->createOrder($orderData, $orderItemsData);

            // Confirm reservation
            $this->inventoryService->confirmReservation($reservation->id, $order->id);

            // Create initial order history
            $order->histories()->create([
                'user_id'             => $user->id,
                'from_status'         => OrderStatus::Pending,
                'to_status'           => OrderStatus::Pending,
                'from_payment_status' => PaymentStatus::Pending,
                'to_payment_status'   => PaymentStatus::Pending,
                'notes'               => 'Direct Order placed successfully via Buy Now.',
            ]);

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
     * Admin Paginated orders with filtering & search.
     */
    public function getPaginatedOrdersForAdmin(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->orderRepository->getPaginatedOrdersForAdmin($filters, $perPage);
    }

    /**
     * Calculate order statistics.
     */
    public function getOrderStatistics(): array
    {
        return $this->orderRepository->getOrderStatistics();
    }

    /**
     * Update order and payment status under transaction.
     */
    public function updateOrderStatusAndPaymentStatus(
        Order $order,
        OrderStatus $newStatus,
        PaymentStatus $newPaymentStatus,
        ?string $internalNotes = null,
        ?int $userId = null
    ): void {
        $oldStatus = $order->status;
        $oldPaymentStatus = $order->payment_status;
        $actorId = $userId ?? auth()->id() ?? $order->user_id;

        $shouldNotify = false;

        DB::transaction(function () use (
            $order,
            $newStatus,
            $newPaymentStatus,
            $internalNotes,
            $actorId,
            $oldStatus,
            $oldPaymentStatus,
            &$shouldNotify
        ) {
            // Validate transition if status is changing
            if ($oldStatus !== $newStatus) {
                if (! $oldStatus->canTransitionTo($newStatus)) {
                    throw ValidationException::withMessages([
                        'status' => "Invalid status transition from {$oldStatus->label()} to {$newStatus->label()}.",
                    ]);
                }
                $shouldNotify = true;
            }

            $updateData = [
                'status'         => $newStatus,
                'payment_status' => $newPaymentStatus,
            ];

            if ($newStatus === OrderStatus::Shipped && $oldStatus !== OrderStatus::Shipped) {
                $updateData['shipped_at'] = now();
            } elseif ($newStatus === OrderStatus::Delivered && $oldStatus !== OrderStatus::Delivered) {
                $updateData['delivered_at'] = now();
            }

            if ($internalNotes !== null) {
                $updateData['internal_notes'] = $internalNotes;
            }

            // Generate invoice number if payment is completed and doesn't exist
            if (($newStatus === OrderStatus::Paid || $newPaymentStatus === PaymentStatus::Paid) && ! $order->invoice_number) {
                $updateData['invoice_number'] = $this->generateInvoiceNumber();
            }

            // Restore inventory stock if cancelled/refunded
            $isCancellingOrRefunding = in_array($newStatus, [OrderStatus::Cancelled, OrderStatus::Refunded], true) &&
                ! in_array($oldStatus, [OrderStatus::Cancelled, OrderStatus::Refunded], true);
            $isPaymentRefunding = $newPaymentStatus === PaymentStatus::Refunded && $oldPaymentStatus !== PaymentStatus::Refunded;

            if ($isCancellingOrRefunding || $isPaymentRefunding) {
                $this->inventoryService->restoreStockForOrder($order);
            }

            // Update database row
            $order->update($updateData);

            // Record history transition
            if ($oldStatus !== $newStatus || $oldPaymentStatus !== $newPaymentStatus || $internalNotes !== null) {
                $order->histories()->create([
                    'user_id'             => $actorId,
                    'from_status'         => $oldStatus,
                    'to_status'           => $newStatus,
                    'from_payment_status' => $oldPaymentStatus,
                    'to_payment_status'   => $newPaymentStatus,
                    'notes'               => $internalNotes ?? 'Order status updated by administrative panel.',
                ]);
            }

            // Log activity
            ActivityLoggerService::log(
                'order_status_change',
                $actorId,
                "Updated order #{$order->order_number} status from {$oldStatus->value} to {$newStatus->value}"
            );
        });

        // Dispatch notification after transaction commits successfully
        if ($shouldNotify) {
            $user = $order->user;
            if ($user) {
                $user->notify(new OrderStatusChangedNotification($order, $newStatus, $internalNotes));
            }
        }
    }

    /**
     * Update Courier Tracking allocation under database transaction.
     */
    public function updateTracking(Order $order, string $courier, string $trackingNumber): void
    {
        DB::transaction(function () use ($order, $courier, $trackingNumber) {
            $courierEnum = Courier::from($courier);
            $actorId = auth()->id();

            $order->update([
                'courier'         => $courierEnum,
                'tracking_number' => $trackingNumber,
            ]);

            // Record to history
            $order->histories()->create([
                'user_id'             => $actorId,
                'from_status'         => $order->status,
                'to_status'           => $order->status,
                'from_payment_status' => $order->payment_status,
                'to_payment_status'   => $order->payment_status,
                'notes'               => "Tracking allocated. Courier: {$courierEnum->label()}, Waybill: {$trackingNumber}",
            ]);

            // Log activity
            ActivityLoggerService::log(
                'order_tracking_update',
                $actorId,
                "Assigned tracking waybill {$trackingNumber} via {$courierEnum->label()} for order #{$order->order_number}"
            );
        });
    }

    /**
     * Bulk updates statuses of select orders.
     */
    public function bulkUpdateStatus(array $ids, string $status, ?string $internalNotes = null): int
    {
        $count = 0;
        $targetStatus = OrderStatus::from($status);

        foreach ($ids as $id) {
            $order = $this->orderRepository->findWithItems((int) $id);
            if ($order) {
                // If transitioning status, align payment status automatically if it transitions to paid
                $paymentStatus = $order->payment_status;
                if ($targetStatus === OrderStatus::Paid) {
                    $paymentStatus = PaymentStatus::Paid;
                } elseif ($targetStatus === OrderStatus::Refunded) {
                    $paymentStatus = PaymentStatus::Refunded;
                }

                $this->updateOrderStatusAndPaymentStatus(
                    $order,
                    $targetStatus,
                    $paymentStatus,
                    $internalNotes ?? 'Bulk order status update.'
                );
                $count++;
            }
        }

        return $count;
    }

    /**
     * Generate unique sequential order number concurrency-safe.
     */
    public function generateOrderNumber(): string
    {
        $year = date('Y');
        $prefix = "WR-{$year}-";

        return DB::transaction(function () use ($year, $prefix) {
            $lastOrder = Order::where('order_number', 'like', $prefix . '%')
                ->orderBy('order_number', 'desc')
                ->lockForUpdate()
                ->first();

            if ($lastOrder) {
                $parts = explode('-', $lastOrder->order_number);
                $seq = (int) end($parts);
                $nextSeq = $seq + 1;
            } else {
                $nextSeq = 100001;
            }

            return $prefix . $nextSeq;
        });
    }

    /**
     * Generate unique sequential invoice number concurrency-safe.
     */
    public function generateInvoiceNumber(): string
    {
        $year = date('Y');
        $prefix = "INV-{$year}-";

        return DB::transaction(function () use ($year, $prefix) {
            $lastOrder = Order::where('invoice_number', 'like', $prefix . '%')
                ->orderBy('invoice_number', 'desc')
                ->lockForUpdate()
                ->first();

            if ($lastOrder) {
                $parts = explode('-', $lastOrder->invoice_number);
                $seq = (int) end($parts);
                $nextSeq = $seq + 1;
            } else {
                $nextSeq = 1;
            }

            return $prefix . str_pad((string)$nextSeq, 6, '0', STR_PAD_LEFT);
        });
    }

    /**
     * Generate a WhatsApp deep link URL containing order details for confirmation.
     */
    public function generateWhatsAppUrl(Order $order): string
    {
        $businessPhone = config('werush.whatsapp.order_number', '');
        // Clean phone number: remove all non-digit characters
        $cleanPhone = preg_replace('/\D/', '', $businessPhone);

        if (empty($cleanPhone)) {
            return '';
        }

        // Load items if not loaded
        $order->loadMissing('items.product', 'user');

        $message = "Hello WeRush,\n\n";
        $message .= "I would like to place an order.\n\n";
        $message .= "Order Number: {$order->order_number}\n\n";
        
        $message .= "Items:\n";
        foreach ($order->items as $item) {
            $variantName = $item->variant_name ?? 'Standard';
            $message .= "• {$item->product_name} — {$variantName} (SKU: {$item->sku}) — {$item->quantity} × ₹" . number_format((float)$item->unit_price) . "\n";
            $message .= "  Subtotal: ₹" . number_format((float)$item->subtotal) . " | Tax: " . number_format((float)$item->tax_rate, 2) . "% (₹" . number_format((float)$item->tax_amount) . ")\n";
        }
        $message .= "\n";

        $message .= "Order Subtotal: ₹" . number_format((float)$order->subtotal) . "\n";
        $message .= "Total Tax: ₹" . number_format((float)$order->tax_amount) . "\n";
        $shippingText = $order->shipping_amount == 0 ? 'Complimentary' : '₹' . number_format((float)$order->shipping_amount);
        $message .= "Shipping: {$shippingText}\n";
        $message .= "Grand Total: ₹" . number_format((float)$order->total) . "\n\n";

        $message .= "Customer:\n";
        $message .= "Name: " . ($order->user->name ?? 'N/A') . "\n";
        $message .= "Phone: " . ($order->user->phone ?? 'N/A') . "\n\n";

        $address = $order->address_snapshot;
        $message .= "Delivery Address:\n";
        $message .= "Recipient: " . ($address['recipient_name'] ?? 'N/A') . "\n";
        $message .= "Line 1: " . ($address['line1'] ?? '') . "\n";
        if (!empty($address['line2'])) {
            $message .= "Line 2: " . $address['line2'] . "\n";
        }
        $message .= "City/State: " . ($address['city'] ?? '') . ", " . ($address['state'] ?? '') . " - " . ($address['postal_code'] ?? '') . "\n";
        $message .= "Phone: " . ($address['phone'] ?? '') . "\n\n";

        $message .= "Payment Method: Cash on Delivery\n";
        $message .= "Payment Status: Pending\n\n";

        $message .= "Please confirm my order.\n\n";
        $message .= "WeRush Luxury Fragrance House";

        return "https://wa.me/{$cleanPhone}?text=" . rawurlencode($message);
    }
}
