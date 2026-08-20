<?php

declare(strict_types=1);

namespace App\Domains\Orders\Models;

use App\Models\User;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderHistory extends Model
{
    protected $table = 'order_histories';

    protected $fillable = [
        'order_id',
        'user_id',
        'from_status',
        'to_status',
        'from_payment_status',
        'to_payment_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'from_status'         => OrderStatus::class,
            'to_status'           => OrderStatus::class,
            'from_payment_status' => PaymentStatus::class,
            'to_payment_status'   => PaymentStatus::class,
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
