<?php

declare(strict_types=1);

namespace App\Domains\Inventory\Repositories\Contracts;

use App\Domains\Inventory\Models\InventoryMovement;
use App\Domains\Inventory\Models\InventoryReservation;
use App\Domains\Shop\Models\ProductVariant;
use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Collection;

interface InventoryRepositoryInterface
{
    /**
     * Retrieve a product variant with pessimistic row-level locking (lockForUpdate).
     */
    public function findVariantWithLock(int $variantId): ?ProductVariant;

    /**
     * Create a new inventory reservation record.
     */
    public function createReservation(array $data): InventoryReservation;

    /**
     * Update the status of a reservation record.
     */
    public function updateReservationStatus(int $reservationId, ReservationStatus $status, ?int $orderId = null): bool;

    /**
     * Create an inventory movement audit log.
     */
    public function createMovement(array $data): InventoryMovement;

    /**
     * Get all active reservations that have passed their expiration timestamp.
     */
    public function getExpiredActiveReservations(): Collection;

    /**
     * Retrieve inventory movement records.
     */
    public function getMovementHistory(?int $variantId = null, int $limit = 50): Collection;

    /**
     * Get active reservations for a user or session.
     */
    public function getActiveReservationsForContext(?int $userId, ?string $sessionId): Collection;
}
