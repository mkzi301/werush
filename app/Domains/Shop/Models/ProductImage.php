<?php

declare(strict_types=1);

namespace App\Domains\Shop\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'path',
        'alt_text',
        'is_primary',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopePrimary($query): mixed
    {
        return $query->where('is_primary', true);
    }

    public function scopeOrdered($query): mixed
    {
        return $query->orderBy('sort_order');
    }

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    public function getThumbnailUrlAttribute(): string
    {
        $filenameWebp = pathinfo($this->path, PATHINFO_FILENAME) . '.webp';
        $webpPath = 'products/thumbs/' . $filenameWebp;
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($webpPath)) {
            return asset('storage/' . $webpPath);
        }

        $thumbPath = 'products/thumbs/' . basename($this->path);
        return \Illuminate\Support\Facades\Storage::disk('public')->exists($thumbPath)
            ? asset('storage/' . $thumbPath)
            : asset('storage/' . $this->path);
    }

    public function getMediumUrlAttribute(): string
    {
        $filenameWebp = pathinfo($this->path, PATHINFO_FILENAME) . '.webp';
        $webpPath = 'products/medium/' . $filenameWebp;
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($webpPath)) {
            return asset('storage/' . $webpPath);
        }

        $mediumPath = 'products/medium/' . basename($this->path);
        return \Illuminate\Support\Facades\Storage::disk('public')->exists($mediumPath)
            ? asset('storage/' . $mediumPath)
            : asset('storage/' . $this->path);
    }

    public function getLargeUrlAttribute(): string
    {
        $filenameWebp = pathinfo($this->path, PATHINFO_FILENAME) . '.webp';
        $webpPath = 'products/large/' . $filenameWebp;
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($webpPath)) {
            return asset('storage/' . $webpPath);
        }

        $largePath = 'products/large/' . basename($this->path);
        return \Illuminate\Support\Facades\Storage::disk('public')->exists($largePath)
            ? asset('storage/' . $largePath)
            : asset('storage/' . $this->path);
    }
}
