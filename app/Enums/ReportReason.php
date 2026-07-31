<?php

declare(strict_types=1);

namespace App\Enums;

enum ReportReason: string
{
    case Spam       = 'spam';
    case Offensive  = 'offensive';
    case Fake       = 'fake';
    case Harassment = 'harassment';
    case Other      = 'other';
}
