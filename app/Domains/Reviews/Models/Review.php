<?php

declare(strict_types=1);

namespace App\Domains\Reviews\Models;

use App\Domains\Orders\Models\Order;
use App\Domains\Shop\Models\Product;
use App\Enums\ReviewStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'product_id',
        'order_id',
        'rating',
        'title',
        'comment',
        'is_verified_purchase',
        'status',
        'helpful_count',
        'unhelpful_count',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'rating'               => 'integer',
            'is_verified_purchase' => 'boolean',
            'status'               => ReviewStatus::class,
            'helpful_count'        => 'integer',
            'unhelpful_count'      => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ReviewImage::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(ReviewVote::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(ReviewReport::class);
    }

    public function scopeApproved($query): mixed
    {
        return $query->where('status', ReviewStatus::Approved->value);
    }

    public function scopePending($query): mixed
    {
        return $query->where('status', ReviewStatus::Pending->value);
    }

    public function scopeRejected($query): mixed
    {
        return $query->where('status', ReviewStatus::Rejected->value);
    }
}
