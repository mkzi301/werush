<?php

declare(strict_types=1);

namespace App\Policies;

use App\Domains\Reviews\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    /**
     * Determine whether the user can create a review for a product.
     */
    public function create(User $user): bool
    {
        return ! $user->isAdmin();
    }

    /**
     * Determine whether the user can update the review.
     */
    public function update(User $user, Review $review): bool
    {
        return (int) $user->id === (int) $review->user_id;
    }

    /**
     * Determine whether the user can delete the review.
     */
    public function delete(User $user, Review $review): bool
    {
        return (int) $user->id === (int) $review->user_id || $user->isAdmin();
    }

    /**
     * Determine whether the user can vote on the review.
     */
    public function vote(User $user, Review $review): bool
    {
        return (int) $user->id !== (int) $review->user_id;
    }

    /**
     * Determine whether the user can report the review.
     */
    public function report(User $user, Review $review): bool
    {
        return (int) $user->id !== (int) $review->user_id;
    }

    /**
     * Determine whether the user can moderate reviews.
     */
    public function moderate(User $user): bool
    {
        return $user->isAdmin();
    }
}
