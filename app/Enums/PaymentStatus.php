<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending    = 'pending';
    case Authorized = 'authorized';
    case Captured   = 'captured';
    case Paid       = 'paid';
    case Failed     = 'failed';
    case Cancelled  = 'cancelled';
    case Refunded   = 'refunded';

    public function label(): string
    {
        return match($this) {
            self::Pending    => 'Pending',
            self::Authorized => 'Authorized',
            self::Captured   => 'Captured',
            self::Paid       => 'Paid',
            self::Failed     => 'Failed',
            self::Cancelled  => 'Cancelled',
            self::Refunded   => 'Refunded',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Pending    => 'yellow',
            self::Authorized => 'blue',
            self::Captured   => 'indigo',
            self::Paid       => 'green',
            self::Failed     => 'red',
            self::Cancelled  => 'purple',
            self::Refunded   => 'gray',
        };
    }
}
