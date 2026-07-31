<?php

declare(strict_types=1);

namespace App\Domains\Reviews\Models;

use App\Enums\ReportReason;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewReport extends Model
{
    protected $fillable = [
        'review_id',
        'user_id',
        'reason',
        'details',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'reason' => ReportReason::class,
        ];
    }

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
