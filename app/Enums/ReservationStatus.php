<?php

declare(strict_types=1);

namespace App\Enums;

enum ReservationStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Expired = 'expired';
    case Cancelled = 'cancelled';
}
