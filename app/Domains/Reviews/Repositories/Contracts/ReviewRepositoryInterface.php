<?php

declare(strict_types=1);

namespace App\Domains\Reviews\Repositories\Contracts;

use App\Domains\Reviews\Models\Review;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ReviewRepositoryInterface
{
    /**
     * Get paginated approved reviews for a product with eager-loaded user, images, and user votes.
     */
    public function getPaginatedForProduct(int $productId, string $sortBy = 'newest', int $perPage = 10): LengthAwarePaginator;

    /**
     * Calculate 1-5 star distribution count and average score breakdown.
     */
    public function getRatingBreakdown(int $productId): array;

    /**
     * Retrieve a customer's review for a given product.
     */
    public function getUserReviewForProduct(int $userId, int $productId): ?Review;

    /**
     * Retrieve paginated reviews for administrator moderation dashboard.
     */
    public function getAdminModerationList(array $filters, int $perPage = 20): LengthAwarePaginator;

    /**
     * Create review record.
     */
    public function create(array $data): Review;

    /**
     * Update review record.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete review record.
     */
    public function delete(int $id): bool;
}
