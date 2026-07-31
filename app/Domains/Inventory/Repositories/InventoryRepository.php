<?php

declare(strict_types=1);

namespace App\Domains\Inventory\Repositories;

use App\Domains\Inventory\Models\InventoryMovement;
use App\Domains\Inventory\Models\InventoryReservation;
use App\Domains\Inventory\Repositories\Contracts\InventoryRepositoryInterface;
use App\Domains\Shop\Models\ProductVariant;
use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Collection;

class InventoryRepository implements InventoryRepositoryInterface
{
    /**
     * Retrieve a product variant with pessimistic row-level locking (lockForUpdate).
     */
    public function findVariantWithLock(int $variantId): ?ProductVariant
    {
        return ProductVariant::where('id', $variantId)
            ->lockForUpdate()
            ->first();
    }

    /**
     * Create a new inventory reservation record.
     */
    public function createReservation(array $data): InventoryReservation
    {
        return InventoryReservation::create($data);
    }

    /**
     * Update the status of a reservation record.
     */
    public function updateReservationStatus(int $reservationId, ReservationStatus $status, ?int $orderId = null): bool
    {
        $reservation = InventoryReservation::find($reservationId);

        if (! $reservation) {
            return false;
        }

        $updateData = ['status' => $status->value];

        if ($status === ReservationStatus::Cancelled || $status === ReservationStatus::Expired) {
            $updateData['released_at'] = now();
        }

        if ($orderId !== null) {
            $updateData['order_id'] = $orderId;
        }

        return $reservation->update($updateData);
    }

    /**
     * Create an inventory movement audit log.
     */
    public function createMovement(array $data): InventoryMovement
    {
        return InventoryMovement::create($data);
    }

    /**
     * Get all active reservations that have passed their expiration timestamp.
     */
    public function getExpiredActiveReservations(): Collection
    {
        return InventoryReservation::where('status', ReservationStatus::Active->value)
            ->where('expires_at', '<=', now())
            ->with('variant')
            ->get();
    }

    /**
     * Retrieve inventory movement records.
     */
    public function getMovementHistory(?int $variantId = null, int $limit = 50): Collection
    {
        $query = InventoryMovement::with(['variant.product', 'adminUser', 'order'])
            ->orderByDesc('created_at');

        if ($variantId !== null) {
            $query->where('product_variant_id', $variantId);
        }

        return $query->limit($limit)->get();
    }

    /**
     * Get active reservations for a user or session.
     */
    public function getActiveReservationsForContext(?int $userId, ?string $sessionId): Collection
    {
        $query = InventoryReservation::where('status', ReservationStatus::Active->value)
            ->where('expires_at', '>', now())
            ->with('variant');

        if ($userId !== null) {
            $query->where('user_id', $userId);
        } elseif ($sessionId !== null) {
            $query->where('session_id', $sessionId);
        } else {
            return new Collection();
        }

        return $query->get();
    }
}
