<?php

declare(strict_types=1);

namespace App\Enums;

enum ProductStatus: string
{
    case Draft    = 'draft';
    case Active   = 'active';
    case Hidden   = 'hidden';
    case Archived = 'archived';

    public function label(): string
    {
        return match($this) {
            self::Draft    => 'Draft',
            self::Active   => 'Active',
            self::Hidden   => 'Hidden',
            self::Archived => 'Archived',
        };
    }

    public function isPublic(): bool
    {
        return $this === self::Active;
    }
}
