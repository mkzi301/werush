<?php

declare(strict_types=1);

namespace App\Domains\Reviews\Repositories;

use App\Domains\Reviews\Models\Review;
use App\Domains\Reviews\Repositories\Contracts\ReviewRepositoryInterface;
use App\Enums\ReviewStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ReviewRepository implements ReviewRepositoryInterface
{
    /**
     * Get paginated approved reviews for a product with sorting options.
     */
    public function getPaginatedForProduct(int $productId, string $sortBy = 'newest', int $perPage = 10): LengthAwarePaginator
    {
        $query = Review::with(['user', 'images', 'votes'])
            ->where('product_id', $productId)
            ->where('status', ReviewStatus::Approved->value);

        match ($sortBy) {
            'most_helpful'   => $query->orderByDesc('helpful_count')->orderByDesc('created_at'),
            'highest_rating' => $query->orderByDesc('rating')->orderByDesc('created_at'),
            'lowest_rating'  => $query->orderBy('rating')->orderByDesc('created_at'),
            default          => $query->orderByDesc('created_at'),
        };

        return $query->paginate($perPage);
    }

    /**
     * Calculate 1-5 star distribution count and average score breakdown with caching.
     */
    public function getRatingBreakdown(int $productId): array
    {
        return Cache::remember("product_rating_breakdown_{$productId}", 86400, function () use ($productId) {
            $approvedQuery = Review::where('product_id', $productId)
                ->where('status', ReviewStatus::Approved->value);

            $total = (int) $approvedQuery->count();
            $avg = $total > 0 ? (float) $approvedQuery->avg('rating') : 0.00;

            $counts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];

            $distribution = Review::where('product_id', $productId)
                ->where('status', ReviewStatus::Approved->value)
                ->select('rating', DB::raw('count(*) as count'))
                ->groupBy('rating')
                ->pluck('count', 'rating')
                ->toArray();

            foreach ($counts as $star => $count) {
                $counts[$star] = (int) ($distribution[$star] ?? 0);
            }

            return [
                'average'      => round($avg, 2),
                'total_count'  => $total,
                'distribution' => $counts,
            ];
        });
    }

    /**
     * Retrieve a customer's review for a given product.
     */
    public function getUserReviewForProduct(int $userId, int $productId): ?Review
    {
        return Review::with('images')
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();
    }

    /**
     * Retrieve paginated reviews for administrator moderation dashboard.
     */
    public function getAdminModerationList(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        $query = Review::with(['user', 'product', 'images', 'reports.user'])
            ->withCount('reports')
            ->orderByDesc('created_at');

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['reported'])) {
            $query->has('reports');
        }

        if (! empty($filters['search'])) {
            $term = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                  ->orWhere('comment', 'like', $term)
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term)->orWhere('email', 'like', $term))
                  ->orWhereHas('product', fn ($p) => $p->where('name', 'like', $term));
            });
        }

        return $query->paginate($perPage);
    }

    /**
     * Create review record.
     */
    public function create(array $data): Review
    {
        return Review::create($data);
    }

    /**
     * Update review record.
     */
    public function update(int $id, array $data): bool
    {
        $review = Review::find($id);

        return $review ? $review->update($data) : false;
    }

    /**
     * Delete review record.
     */
    public function delete(int $id): bool
    {
        $review = Review::find($id);

        return $review ? (bool) $review->delete() : false;
    }
}
