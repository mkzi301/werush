<?php

declare(strict_types=1);

namespace App\Domains\Payments\Models;

use App\Domains\Orders\Models\Order;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = [
        'payment_id',
        'order_id',
        'provider',
        'provider_payment_id',
        'provider_order_id',
        'amount',
        'currency',
        'status',
        'method',
        'gateway_response',
        'transaction_reference',
        'paid_at',
        'refunded_at',
        'failure_reason',
    ];

    protected function casts(): array
    {
        return [
            'amount'           => 'decimal:2',
            'status'           => PaymentStatus::class,
            'gateway_response' => 'array',
            'paid_at'          => 'datetime',
            'refunded_at'      => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(PaymentHistory::class)->orderByDesc('created_at');
    }
}
