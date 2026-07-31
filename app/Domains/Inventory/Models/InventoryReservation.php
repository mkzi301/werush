<?php

declare(strict_types=1);

namespace App\Domains\Inventory\Models;

use App\Domains\Orders\Models\Order;
use App\Domains\Shop\Models\ProductVariant;
use App\Enums\ReservationStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryReservation extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'order_id',
        'product_variant_id',
        'quantity',
        'expires_at',
        'released_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'expires_at'  => 'datetime',
            'released_at' => 'datetime',
            'status'      => ReservationStatus::class,
            'quantity'    => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function scopeActive($query): mixed
    {
        return $query->where('status', ReservationStatus::Active->value)
                     ->where('expires_at', '>', now());
    }
}
