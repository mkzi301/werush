<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentMethod: string
{
    case CashOnDelivery = 'cod';
    case Razorpay       = 'razorpay';

    public function label(): string
    {
        return match($this) {
            self::CashOnDelivery => 'Cash on Delivery',
            self::Razorpay       => 'Razorpay',
        };
    }

    public function requiresOnlinePayment(): bool
    {
        return $this === self::Razorpay;
    }
}
