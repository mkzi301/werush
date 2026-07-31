<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Domains\Reviews\Models\Review;
use App\Domains\Reviews\Repositories\Contracts\ReviewRepositoryInterface;
use App\Domains\Reviews\Services\ReviewService;
use App\Domains\Shop\Models\Product;
use App\Enums\ReportReason;
use App\Http\Controllers\Controller;
use App\Http\Requests\Reviews\ReportReviewRequest;
use App\Http\Requests\Reviews\StoreReviewRequest;
use App\Http\Requests\Reviews\UpdateReviewRequest;
use App\Http\Requests\Reviews\VoteReviewRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function __construct(
        private readonly ReviewService $reviewService,
        private readonly ReviewRepositoryInterface $reviewRepository,
    ) {}

    /**
     * Get paginated approved reviews for a product (JSON / AJAX sync).
     */
    public function index(Product $product, Request $request): JsonResponse
    {
        $sortBy = $request->input('sort', 'newest');
        $reviews = $this->reviewRepository->getPaginatedForProduct($product->id, $sortBy, 10);
        $stats = $this->reviewRepository->getRatingBreakdown($product->id);

        return response()->json([
            'reviews' => $reviews,
            'stats'   => $stats,
        ]);
    }

    /**
     * Store customer review submission.
     */
    public function store(StoreReviewRequest $request, Product $product): RedirectResponse|JsonResponse
    {
        Gate::authorize('create', Review::class);

        $images = $request->file('images', []);
        $review = $this->reviewService->createReview(
            auth()->user(),
            $product,
            $request->validated(),
            $images
        );

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Your review has been submitted successfully and is pending concierge approval.',
                'review'  => $review,
            ]);
        }

        return redirect()->back()->with('success', 'Thank you! Your fragrance review has been submitted for moderation.');
    }

    /**
     * Update customer review.
     */
    public function update(UpdateReviewRequest $request, Review $review): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $review);

        $newImages = $request->file('images', []);
        $deletedImageIds = $request->input('delete_images', []);

        $updatedReview = $this->reviewService->updateReview(
            $review,
            $request->validated(),
            $newImages,
            $deletedImageIds
        );

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Review updated successfully and resubmitted for moderation.',
                'review'  => $updatedReview,
            ]);
        }

        return redirect()->back()->with('success', 'Your review has been updated successfully.');
    }

    /**
     * Delete customer review.
     */
    public function destroy(Request $request, Review $review): RedirectResponse|JsonResponse
    {
        Gate::authorize('delete', $review);

        $this->reviewService->deleteReview($review);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Review deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Review deleted successfully.');
    }

    /**
     * Vote helpful / unhelpful on a review.
     */
    public function vote(VoteReviewRequest $request, Review $review): JsonResponse|RedirectResponse
    {
        Gate::authorize('vote', $review);

        $isHelpful = (bool) $request->input('is_helpful');
        $this->reviewService->voteReview($review, auth()->user(), $isHelpful);

        if ($request->wantsJson()) {
            return response()->json([
                'message'         => 'Vote recorded.',
                'helpful_count'   => $review->fresh()->helpful_count,
                'unhelpful_count' => $review->fresh()->unhelpful_count,
            ]);
        }

        return redirect()->back()->with('success', 'Thank you for your feedback.');
    }

    /**
     * Report an inappropriate review.
     */
    public function report(ReportReviewRequest $request, Review $review): JsonResponse|RedirectResponse
    {
        Gate::authorize('report', $review);

        $reason = ReportReason::from($request->input('reason'));
        $details = $request->input('details');

        $this->reviewService->reportReview($review, auth()->user(), $reason, $details);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Review has been reported to moderation concierge.']);
        }

        return redirect()->back()->with('success', 'Review reported for moderation review.');
    }
}
