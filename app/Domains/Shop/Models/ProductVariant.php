<?php

declare(strict_types=1);

namespace App\Domains\Shop\Models;

use App\Domains\Inventory\Models\InventoryMovement;
use App\Domains\Inventory\Models\InventoryReservation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'price',
        'stock',
        'stock_quantity',
        'reserved_quantity',
        'low_stock_threshold',
        'allow_backorders',
        'track_inventory',
        'sort_order',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function (ProductVariant $variant) {
            if (empty($variant->stock_quantity) && ! empty($variant->stock)) {
                $variant->stock_quantity = (int) $variant->stock;
            }
        });
    }

    protected function casts(): array
    {
        return [
            'price'               => 'decimal:2',
            'stock'               => 'integer',
            'stock_quantity'      => 'integer',
            'reserved_quantity'   => 'integer',
            'low_stock_threshold' => 'integer',
            'allow_backorders'    => 'boolean',
            'track_inventory'     => 'boolean',
            'sort_order'          => 'integer',
            'is_active'           => 'boolean',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(InventoryReservation::class, 'product_variant_id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class, 'product_variant_id');
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeActive($query): mixed
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query): mixed
    {
        return $query->orderBy('sort_order');
    }

    // -------------------------------------------------------------------------
    // Accessors & Stock Helpers
    // -------------------------------------------------------------------------

    public function getEffectivePriceAttribute(): string
    {
        return (string) ($this->price ?? $this->product->base_price);
    }

    /**
     * Compute Available Stock = max(0, stock_quantity - reserved_quantity)
     */
    public function getAvailableStockAttribute(): int
    {
        if (! $this->track_inventory) {
            return 999;
        }

        return max(0, $this->stock_quantity - $this->reserved_quantity);
    }

    public function isLowStock(): bool
    {
        if (! $this->track_inventory || $this->isOutOfStock()) {
            return false;
        }

        return $this->available_stock <= $this->low_stock_threshold;
    }

    public function isOutOfStock(): bool
    {
        if (! $this->track_inventory) {
            return false;
        }

        if ($this->allow_backorders) {
            return false;
        }

        return $this->available_stock <= 0;
    }

    public function hasAvailableStock(int $quantity = 1): bool
    {
        if (! $this->track_inventory || $this->allow_backorders) {
            return true;
        }

        return $this->available_stock >= $quantity;
    }
}
