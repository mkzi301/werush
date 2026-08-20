<?php

declare(strict_types=1);

namespace App\Domains\Inventory\Services;

use App\Domains\Inventory\Models\InventoryMovement;
use App\Domains\Inventory\Models\InventoryReservation;
use App\Domains\Inventory\Repositories\Contracts\InventoryRepositoryInterface;
use App\Domains\Shop\Models\ProductVariant;
use App\Enums\InventoryMovementType;
use App\Enums\ReservationStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Domains\Orders\Models\Order;
use App\Services\ActivityLoggerService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function __construct(
        private readonly InventoryRepositoryInterface $inventoryRepository,
    ) {}

    /**
     * Reserve inventory for 15 minutes during checkout using row-level locking.
     */
    public function reserveInventory(int $variantId, int $quantity, ?int $userId, ?string $sessionId): InventoryReservation
    {
        return DB::transaction(function () use ($variantId, $quantity, $userId, $sessionId) {
            $variant = $this->inventoryRepository->findVariantWithLock($variantId);

            if (! $variant) {
                throw ValidationException::withMessages([
                    'variant_id' => 'Fragrance variant not found.',
                ]);
            }

            if (! $variant->is_active || ! $variant->product->is_active) {
                throw ValidationException::withMessages([
                    'variant_id' => "Fragrance '{$variant->product->name}' is currently unavailable.",
                ]);
            }

            if (! $variant->hasAvailableStock($quantity)) {
                throw ValidationException::withMessages([
                    'quantity' => "Insufficient available stock for '{$variant->product->name} ({$variant->name})'. Only {$variant->available_stock} available.",
                ]);
            }

            $previousStock = $variant->available_stock;

            // Increment reserved quantity
            if ($variant->track_inventory) {
                $variant->increment('reserved_quantity', $quantity);
            }

            $reservation = $this->inventoryRepository->createReservation([
                'user_id'            => $userId,
                'session_id'         => $sessionId,
                'product_variant_id' => $variantId,
                'quantity'           => $quantity,
                'expires_at'         => now()->addMinutes(15),
                'status'             => ReservationStatus::Active->value,
            ]);

            // Create movement record
            $this->inventoryRepository->createMovement([
                'product_variant_id' => $variantId,
                'previous_stock'     => $previousStock,
                'new_stock'          => $variant->fresh()->available_stock,
                'quantity_changed'   => $quantity,
                'movement_type'      => InventoryMovementType::Reservation->value,
                'reason'             => "15-minute checkout stock reservation (#{$reservation->id})",
            ]);

            return $reservation;
        });
    }

    /**
     * Release an active reservation (e.g. checkout cancelled or expired).
     */
    public function releaseReservation(int $reservationId, string $reason = 'cancelled'): bool
    {
        return DB::transaction(function () use ($reservationId, $reason) {
            $reservation = InventoryReservation::find($reservationId);

            if (! $reservation || $reservation->status !== ReservationStatus::Active) {
                return false;
            }

            $variant = $this->inventoryRepository->findVariantWithLock($reservation->product_variant_id);

            if (! $variant) {
                return false;
            }

            $previousStock = $variant->available_stock;

            if ($variant->track_inventory) {
                $variant->decrement('reserved_quantity', min($variant->reserved_quantity, $reservation->quantity));
            }

            $targetStatus = $reason === 'expired' ? ReservationStatus::Expired : ReservationStatus::Cancelled;
            $this->inventoryRepository->updateReservationStatus($reservation->id, $targetStatus);

            $this->inventoryRepository->createMovement([
                'product_variant_id' => $variant->id,
                'previous_stock'     => $previousStock,
                'new_stock'          => $variant->fresh()->available_stock,
                'quantity_changed'   => $reservation->quantity,
                'movement_type'      => InventoryMovementType::ReservationRelease->value,
                'reason'             => "Released reservation (#{$reservation->id}) - Reason: {$reason}",
            ]);

            return true;
        });
    }

    /**
     * Convert reservation to completed purchase upon order placement.
     */
    public function confirmReservation(int $reservationId, int $orderId): bool
    {
        return DB::transaction(function () use ($reservationId, $orderId) {
            $reservation = InventoryReservation::find($reservationId);

            if (! $reservation || $reservation->status !== ReservationStatus::Active) {
                return false;
            }

            $variant = $this->inventoryRepository->findVariantWithLock($reservation->product_variant_id);

            if (! $variant) {
                return false;
            }

            $previousStock = $variant->stock_quantity;

            if ($variant->track_inventory) {
                $variant->decrement('reserved_quantity', min($variant->reserved_quantity, $reservation->quantity));
                $variant->decrement('stock_quantity', $reservation->quantity);
                $variant->decrement('stock', $reservation->quantity); // Keep legacy column in sync
                $variant->product->decrement('stock', $reservation->quantity);
            }

            $this->inventoryRepository->updateReservationStatus($reservation->id, ReservationStatus::Completed, $orderId);

            $this->inventoryRepository->createMovement([
                'product_variant_id' => $variant->id,
                'previous_stock'     => $previousStock,
                'new_stock'          => $variant->fresh()->stock_quantity,
                'quantity_changed'   => -$reservation->quantity,
                'movement_type'      => InventoryMovementType::Purchase->value,
                'reason'             => "Completed purchase for Order #{$orderId}",
                'order_id'           => $orderId,
            ]);

            return true;
        });
    }

    /**
     * Perform an admin stock adjustment.
     */
    public function adjustStock(
        int $variantId,
        int $newStockQuantity,
        InventoryMovementType $type,
        string $reason,
        ?int $adminUserId = null
    ): void {
        DB::transaction(function () use ($variantId, $newStockQuantity, $type, $reason, $adminUserId) {
            $variant = $this->inventoryRepository->findVariantWithLock($variantId);

            if (! $variant) {
                throw ValidationException::withMessages([
                    'variant_id' => 'Product variant not found.',
                ]);
            }

            $previousStock = $variant->stock_quantity;
            $diff = $newStockQuantity - $previousStock;

            $variant->update([
                'stock_quantity' => max(0, $newStockQuantity),
                'stock'          => max(0, $newStockQuantity), // Keep legacy column in sync
            ]);

            $this->inventoryRepository->createMovement([
                'product_variant_id' => $variant->id,
                'previous_stock'     => $previousStock,
                'new_stock'          => max(0, $newStockQuantity),
                'quantity_changed'   => $diff,
                'movement_type'      => $type->value,
                'reason'             => $reason,
                'admin_user_id'      => $adminUserId,
            ]);

            if ($adminUserId) {
                ActivityLoggerService::log(
                    'inventory_adjustment',
                    $adminUserId,
                    "Adjusted stock for '{$variant->product->name} ({$variant->name})' from {$previousStock} to {$newStockQuantity} ({$type->value}). Reason: {$reason}"
                );
            }
        });
    }

    /**
     * Find and release all expired active reservations.
     */
    public function expireReservations(): int
    {
        $expiredReservations = $this->inventoryRepository->getExpiredActiveReservations();
        $count = 0;

        foreach ($expiredReservations as $reservation) {
            if ($this->releaseReservation($reservation->id, 'expired')) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Restore stock to inventory when an order is cancelled or refunded.
     * Prevents duplicate restoration.
     */
    public function restoreStockForOrder(Order $order): bool
    {
        return DB::transaction(function () use ($order) {
            // Prevent duplicate restoration by checking if a cancellation/restock movement already exists for this order
            $alreadyRestored = InventoryMovement::where('order_id', $order->id)
                ->whereIn('movement_type', [
                    InventoryMovementType::Cancellation->value,
                    InventoryMovementType::Restock->value,
                ])
                ->exists();

            if ($alreadyRestored) {
                return false;
            }

            foreach ($order->items as $item) {
                $variant = $this->inventoryRepository->findVariantWithLock($item->variant_id);
                if (!$variant) {
                    continue;
                }

                $previousStock = $variant->stock_quantity;

                if ($variant->track_inventory) {
                    $variant->increment('stock_quantity', $item->quantity);
                    $variant->increment('stock', $item->quantity); // legacy sync
                    if ($variant->product) {
                        $variant->product->increment('stock', $item->quantity);
                    }
                }

                // Determine movement type based on status or payment status
                $movementType = ($order->status === OrderStatus::Refunded || $order->payment_status === PaymentStatus::Refunded)
                    ? InventoryMovementType::Restock
                    : InventoryMovementType::Cancellation;

                $this->inventoryRepository->createMovement([
                    'product_variant_id' => $variant->id,
                    'previous_stock'     => $previousStock,
                    'new_stock'          => $variant->fresh()->stock_quantity,
                    'quantity_changed'   => $item->quantity,
                    'movement_type'      => $movementType->value,
                    'reason'             => "Stock restored for order #{$order->order_number} due to status transition",
                    'order_id'           => $order->id,
                ]);
            }

            return true;
        });
    }
}
