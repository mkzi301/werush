<?php

declare(strict_types=1);

namespace App\Enums;

enum InventoryMovementType: string
{
    case Purchase = 'purchase';
    case Reservation = 'reservation';
    case ReservationRelease = 'reservation_release';
    case AdminAdjustment = 'admin_adjustment';
    case Refund = 'refund';
    case Cancellation = 'cancellation';
    case Restock = 'restock';
    case Damaged = 'damaged';
    case Manual = 'manual';
}
