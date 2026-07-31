<?php

declare(strict_types=1);

namespace App\Domains\Reviews\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewImage extends Model
{
    protected $fillable = [
        'review_id',
        'image_path',
    ];

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }
}
