<?php

declare(strict_types=1);

namespace App\Domains\Shop\Models;

use App\Domains\User\Models\Wishlist;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'base_price',
        'sale_price',
        'stock',
        'is_featured',
        'is_new_arrival',
        'is_best_seller',
        'is_active',
        'status',
        'gender',
        'fragrance_family',
        'concentration',
        'longevity',
        'projection',
        'occasion',
        'season',
        'country_of_origin',
        'fragrance_notes',
        'top_notes',
        'heart_notes',
        'base_notes',
        'ingredients',
        'how_to_use',
        'rating',
        'average_rating',
        'review_count',
        'meta_title',
        'meta_description',
        'og_image',
        'canonical_url',
        'tax_rate',
    ];

    protected function casts(): array
    {
        return [
            'base_price'     => 'decimal:2',
            'sale_price'     => 'decimal:2',
            'stock'          => 'integer',
            'is_featured'    => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_best_seller' => 'boolean',
            'is_active'      => 'boolean',
            'status'         => \App\Enums\ProductStatus::class,
            'rating'         => 'decimal:1',
            'average_rating' => 'decimal:2',
            'review_count'   => 'integer',
            'tax_rate'       => 'decimal:2',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(\App\Domains\Reviews\Models\Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(\App\Domains\Reviews\Models\Review::class)
            ->where('status', \App\Enums\ReviewStatus::Approved->value);
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeActive($query): mixed
    {
        return $query->where('status', \App\Enums\ProductStatus::Active->value);
    }

    public function scopeDraft($query): mixed
    {
        return $query->where('status', \App\Enums\ProductStatus::Draft->value);
    }

    public function scopeArchived($query): mixed
    {
        return $query->where('status', \App\Enums\ProductStatus::Archived->value);
    }

    public function scopeFeatured($query): mixed
    {
        return $query->where('is_featured', true);
    }

    public function scopeNewArrivals($query): mixed
    {
        return $query->where('is_new_arrival', true);
    }

    public function scopeBestSellers($query): mixed
    {
        return $query->where('is_best_seller', true);
    }

    public function scopeInStock($query): mixed
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeLowStock($query): mixed
    {
        $threshold = config('werush.shop.low_stock_threshold', 5);
        return $query->where('stock', '>', 0)->where('stock', '<=', $threshold);
    }

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    public function getEffectivePriceAttribute(): string
    {
        return $this->sale_price ?? $this->base_price;
    }

    public function getIsOnSaleAttribute(): bool
    {
        return $this->sale_price !== null && $this->sale_price < $this->base_price;
    }

    public function getPrimaryImageAttribute(): ?ProductImage
    {
        return $this->images->firstWhere('is_primary', true)
            ?? $this->images->sortBy('sort_order')->first();
    }
}
