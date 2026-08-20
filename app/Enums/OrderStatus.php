<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderStatus: string
{
    case Pending    = 'pending';
    case Confirmed  = 'confirmed';
    case Paid       = 'paid';
    case Processing = 'processing';
    case Packed     = 'packed';
    case Shipped    = 'shipped';
    case Delivered  = 'delivered';
    case Cancelled  = 'cancelled';
    case Refunded   = 'refunded';

    public function label(): string
    {
        return match($this) {
            self::Pending    => 'Pending',
            self::Confirmed  => 'Confirmed',
            self::Paid       => 'Paid',
            self::Processing => 'Processing',
            self::Packed     => 'Packed',
            self::Shipped    => 'Shipped',
            self::Delivered  => 'Delivered',
            self::Cancelled  => 'Cancelled',
            self::Refunded   => 'Refunded',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Pending    => 'yellow',
            self::Confirmed  => 'blue',
            self::Paid       => 'emerald',
            self::Processing => 'indigo',
            self::Packed     => 'teal',
            self::Shipped    => 'purple',
            self::Delivered  => 'green',
            self::Cancelled  => 'red',
            self::Refunded   => 'gray',
        };
    }

    public function isCancellable(): bool
    {
        return in_array($this, [self::Pending, self::Confirmed, self::Paid], strict: true);
    }

    public function canTransitionTo(self $target): bool
    {
        return match ($this) {
            self::Pending    => in_array($target, [self::Paid, self::Cancelled], true),
            self::Paid       => in_array($target, [self::Processing, self::Cancelled, self::Refunded], true),
            self::Processing => in_array($target, [self::Packed, self::Cancelled], true),
            self::Packed     => in_array($target, [self::Shipped, self::Cancelled], true),
            self::Shipped    => in_array($target, [self::Delivered, self::Cancelled], true),
            self::Delivered  => in_array($target, [self::Refunded], true),
            self::Cancelled,
            self::Refunded   => false,
            self::Confirmed  => in_array($target, [self::Paid, self::Processing, self::Cancelled], true),
        };
    }
}
