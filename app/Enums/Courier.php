<?php

declare(strict_types=1);

namespace App\Enums;

enum Courier: string
{
    case FedEx = 'fedex';
    case DHL = 'dhl';
    case BlueDart = 'bluedart';
    case Delhivery = 'delhivery';
    case DTDC = 'dtdc';

    public function label(): string
    {
        return match($this) {
            self::FedEx => 'FedEx',
            self::DHL => 'DHL Express',
            self::BlueDart => 'Blue Dart',
            self::Delhivery => 'Delhivery',
            self::DTDC => 'DTDC',
        };
    }
}
