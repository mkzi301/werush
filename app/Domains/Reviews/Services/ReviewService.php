<?php

declare(strict_types=1);

namespace App\Domains\Reviews\Services;

use App\Domains\Orders\Models\Order;
use App\Domains\Reviews\Models\Review;
use App\Domains\Reviews\Models\ReviewImage;
use App\Domains\Reviews\Models\ReviewReport;
use App\Domains\Reviews\Models\ReviewVote;
use App\Domains\Reviews\Repositories\Contracts\ReviewRepositoryInterface;
use App\Domains\Shop\Models\Product;
use App\Enums\OrderStatus;
use App\Enums\ReportReason;
use App\Enums\ReviewStatus;
use App\Models\User;
use App\Notifications\NewReviewSubmittedNotification;
use App\Notifications\ReviewReportedNotification;
use App\Notifications\ReviewStatusChangedNotification;
use App\Services\ActivityLoggerService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReviewService
{
    public function __construct(
        private readonly ReviewRepositoryInterface $reviewRepository,
    ) {}

    /**
     * Verify if a user has a delivered order for the product.
     */
    public function verifyPurchase(User $user, Product $product): Order
    {
        $deliveredOrder = Order::where('user_id', $user->id)
            ->where('status', OrderStatus::Delivered->value)
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->latest()
            ->first();

        if (! $deliveredOrder) {
            $validator = \Illuminate\Support\Facades\Validator::make([], []);
            $validator->errors()->add('product', 'You can only review products from orders that have been successfully delivered to you.');
            throw new ValidationException($validator);
        }

        return $deliveredOrder;
    }

    /**
     * Submit a new customer review.
     */
    public function createReview(User $user, Product $product, array $data, array $images = []): Review
    {
        return DB::transaction(function () use ($user, $product, $data, $images) {
            // Check if user already reviewed this product
            $existingReview = $this->reviewRepository->getUserReviewForProduct($user->id, $product->id);
            if ($existingReview) {
                $validator = \Illuminate\Support\Facades\Validator::make([], []);
                $validator->errors()->add('product', 'You have already submitted a review for this fragrance. You may edit your existing review.');
                throw new ValidationException($validator);
            }

            // Verify order ownership & status
            $deliveredOrder = $this->verifyPurchase($user, $product);

            // Prepare review data
            $review = $this->reviewRepository->create([
                'user_id'              => $user->id,
                'product_id'           => $product->id,
                'order_id'             => $deliveredOrder->id,
                'rating'               => (int) $data['rating'],
                'title'                => strip_tags(trim($data['title'])),
                'comment'              => strip_tags(trim($data['comment'])),
                'is_verified_purchase' => true,
                'status'               => ReviewStatus::Pending->value,
            ]);

            // Handle image uploads
            if (! empty($images)) {
                $this->uploadReviewImages($review, $images);
            }

            // Clear rating cache for product
            $this->invalidateProductCache($product->id);

            // Audit log
            ActivityLoggerService::log(
                'review_created',
                $user->id,
                "Submitted a new {$review->rating}-star review for '{$product->name}' (Pending moderation)."
            );

            // Notify admins
            try {
                $admins = User::where('role', \App\Enums\UserRole::Admin->value)->get();
                if ($admins->isNotEmpty()) {
                    Notification::send($admins, new NewReviewSubmittedNotification($review));
                }
            } catch (\Throwable $e) {
                logger()->error('Failed to dispatch NewReviewSubmittedNotification: ' . $e->getMessage());
            }

            return $review;
        });
    }

    /**
     * Update an existing review.
     */
    public function updateReview(Review $review, array $data, array $newImages = [], array $deletedImageIds = []): Review
    {
        return DB::transaction(function () use ($review, $data, $newImages, $deletedImageIds) {
            $review->update([
                'rating'  => (int) $data['rating'],
                'title'   => strip_tags(trim($data['title'])),
                'comment' => strip_tags(trim($data['comment'])),
                'status'  => ReviewStatus::Pending->value, // Re-trigger moderation on edits
            ]);

            // Delete requested images
            if (! empty($deletedImageIds)) {
                $imagesToDelete = ReviewImage::where('review_id', $review->id)
                    ->whereIn('id', $deletedImageIds)
                    ->get();

                foreach ($imagesToDelete as $img) {
                    Storage::disk('public')->delete($img->image_path);
                    $img->delete();
                }
            }

            // Upload new images
            if (! empty($newImages)) {
                $this->uploadReviewImages($review, $newImages);
            }

            $this->recalculateProductStats($review->product_id);
            $this->invalidateProductCache($review->product_id);

            ActivityLoggerService::log(
                'review_updated',
                $review->user_id,
                "Updated review for '{$review->product->name}'."
            );

            return $review->fresh(['images']);
        });
    }

    /**
     * Delete a review.
     */
    public function deleteReview(Review $review): bool
    {
        return DB::transaction(function () use ($review) {
            $productId = $review->product_id;
            $userId = $review->user_id;

            // Delete physical images
            foreach ($review->images as $img) {
                Storage::disk('public')->delete($img->image_path);
                $img->delete();
            }

            $result = $review->delete();

            $this->recalculateProductStats($productId);
            $this->invalidateProductCache($productId);

            ActivityLoggerService::log(
                'review_deleted',
                $userId,
                "Deleted review #{$review->id} for Product ID {$productId}."
            );

            return (bool) $result;
        });
    }

    /**
     * Approve a customer review.
     */
    public function approveReview(Review $review, int $adminId): bool
    {
        return DB::transaction(function () use ($review, $adminId) {
            $review->update([
                'status'           => ReviewStatus::Approved->value,
                'rejection_reason' => null,
            ]);

            $this->recalculateProductStats($review->product_id);
            $this->invalidateProductCache($review->product_id);

            ActivityLoggerService::log(
                'review_approved',
                $adminId,
                "Approved review #{$review->id} for '{$review->product->name}'."
            );

            try {
                $review->user->notify(new ReviewStatusChangedNotification($review));
            } catch (\Throwable $e) {
                logger()->error('Failed to notify customer of review approval: ' . $e->getMessage());
            }

            return true;
        });
    }

    /**
     * Reject a customer review.
     */
    public function rejectReview(Review $review, string $reason, int $adminId): bool
    {
        return DB::transaction(function () use ($review, $reason, $adminId) {
            $review->update([
                'status'           => ReviewStatus::Rejected->value,
                'rejection_reason' => strip_tags(trim($reason)),
            ]);

            $this->recalculateProductStats($review->product_id);
            $this->invalidateProductCache($review->product_id);

            ActivityLoggerService::log(
                'review_rejected',
                $adminId,
                "Rejected review #{$review->id}. Reason: {$reason}"
            );

            try {
                $review->user->notify(new ReviewStatusChangedNotification($review));
            } catch (\Throwable $e) {
                logger()->error('Failed to notify customer of review rejection: ' . $e->getMessage());
            }

            return true;
        });
    }

    /**
     * Hide or restore a review.
     */
    public function updateStatus(Review $review, ReviewStatus $status, ?string $reason = null, ?int $adminId = null): bool
    {
        return DB::transaction(function () use ($review, $status, $reason, $adminId) {
            $review->update([
                'status'           => $status->value,
                'rejection_reason' => $reason ? strip_tags(trim($reason)) : null,
            ]);

            $this->recalculateProductStats($review->product_id);
            $this->invalidateProductCache($review->product_id);

            if ($adminId) {
                ActivityLoggerService::log(
                    'review_status_change',
                    $adminId,
                    "Changed status of review #{$review->id} to '{$status->value}'."
                );
            }

            return true;
        });
    }

    /**
     * Process helpful / unhelpful voting on a review.
     */
    public function voteReview(Review $review, User $user, bool $isHelpful): void
    {
        if ($review->user_id === $user->id) {
            $validator = \Illuminate\Support\Facades\Validator::make([], []);
            $validator->errors()->add('review', 'You cannot vote on your own review.');
            throw new ValidationException($validator);
        }

        DB::transaction(function () use ($review, $user, $isHelpful) {
            $existingVote = ReviewVote::where('review_id', $review->id)
                ->where('user_id', $user->id)
                ->first();

            if ($existingVote) {
                if ($existingVote->is_helpful === $isHelpful) {
                    return; // No change
                }
                $existingVote->update(['is_helpful' => $isHelpful]);
            } else {
                ReviewVote::create([
                    'review_id'  => $review->id,
                    'user_id'    => $user->id,
                    'is_helpful' => $isHelpful,
                ]);
            }

            // Recalculate vote tallies
            $helpfulCount = ReviewVote::where('review_id', $review->id)->where('is_helpful', true)->count();
            $unhelpfulCount = ReviewVote::where('review_id', $review->id)->where('is_helpful', false)->count();

            $review->update([
                'helpful_count'   => $helpfulCount,
                'unhelpful_count' => $unhelpfulCount,
            ]);

            ActivityLoggerService::log(
                'helpful_vote',
                $user->id,
                "Voted " . ($isHelpful ? 'helpful' : 'unhelpful') . " on review #{$review->id}."
            );
        });
    }

    /**
     * Report an inappropriate review.
     */
    public function reportReview(Review $review, User $user, ReportReason $reason, ?string $details = null): ReviewReport
    {
        if ($review->user_id === $user->id) {
            $validator = \Illuminate\Support\Facades\Validator::make([], []);
            $validator->errors()->add('review', 'You cannot report your own review.');
            throw new ValidationException($validator);
        }

        $existingReport = ReviewReport::where('review_id', $review->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingReport) {
            $validator = \Illuminate\Support\Facades\Validator::make([], []);
            $validator->errors()->add('report', 'You have already reported this review.');
            throw new ValidationException($validator);
        }

        $report = ReviewReport::create([
            'review_id' => $review->id,
            'user_id'   => $user->id,
            'reason'    => $reason->value,
            'details'   => $details ? strip_tags(trim($details)) : null,
            'status'    => 'pending',
        ]);

        ActivityLoggerService::log(
            'review_reported',
            $user->id,
            "Reported review #{$review->id} for '{$reason->value}'."
        );

        try {
            $admins = User::where('role', \App\Enums\UserRole::Admin->value)->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new ReviewReportedNotification($report));
            }
        } catch (\Throwable $e) {
            logger()->error('Failed to dispatch ReviewReportedNotification: ' . $e->getMessage());
        }

        return $report;
    }

    /**
     * Recalculate denormalized product columns average_rating and review_count.
     */
    public function recalculateProductStats(int $productId): void
    {
        $approvedQuery = Review::where('product_id', $productId)
            ->where('status', ReviewStatus::Approved->value);

        $count = (int) $approvedQuery->count();
        $avg = $count > 0 ? (float) $approvedQuery->avg('rating') : 0.00;

        Product::where('id', $productId)->update([
            'average_rating' => round($avg, 2),
            'review_count'   => $count,
            'rating'         => round($avg, 1), // Sync legacy column
        ]);
    }

    /**
     * Invalidate product rating cache.
     */
    public function invalidateProductCache(int $productId): void
    {
        Cache::forget("product_rating_breakdown_{$productId}");
    }

    /**
     * Upload and attach image files to a review.
     */
    private function uploadReviewImages(Review $review, array $images): void
    {
        $currentCount = $review->images()->count();
        $allowedNew = 5 - $currentCount;

        if ($allowedNew <= 0) {
            return;
        }

        $folder = 'reviews/' . date('Y/m');

        foreach (array_slice($images, 0, $allowedNew) as $file) {
            if ($file instanceof UploadedFile) {
                $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs($folder, $filename, 'public');

                ReviewImage::create([
                    'review_id'  => $review->id,
                    'image_path' => $path,
                ]);
            }
        }
    }
}
