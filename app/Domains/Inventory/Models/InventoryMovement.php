<?php

declare(strict_types=1);

namespace App\Domains\Inventory\Models;

use App\Domains\Orders\Models\Order;
use App\Domains\Shop\Models\ProductVariant;
use App\Enums\InventoryMovementType;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    protected $fillable = [
        'product_variant_id',
        'previous_stock',
        'new_stock',
        'quantity_changed',
        'movement_type',
        'reason',
        'admin_user_id',
        'order_id',
    ];

    protected function casts(): array
    {
        return [
            'previous_stock'   => 'integer',
            'new_stock'        => 'integer',
            'quantity_changed' => 'integer',
            'movement_type'    => InventoryMovementType::class,
        ];
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function adminUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
