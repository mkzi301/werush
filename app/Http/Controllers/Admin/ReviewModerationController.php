<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Reviews\Models\Review;
use App\Domains\Reviews\Repositories\Contracts\ReviewRepositoryInterface;
use App\Domains\Reviews\Services\ReviewService;
use App\Enums\ReviewStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReviewModerationController extends Controller
{
    public function __construct(
        private readonly ReviewService $reviewService,
        private readonly ReviewRepositoryInterface $reviewRepository,
    ) {}

    /**
     * Display the Admin Review Moderation Dashboard.
     */
    public function index(Request $request): View
    {
        Gate::authorize('moderate', Review::class);

        $filters = [
            'status'   => $request->input('status', 'pending'),
            'reported' => $request->boolean('reported'),
            'search'   => $request->input('search'),
        ];

        $reviews = $this->reviewRepository->getAdminModerationList($filters, 20);

        $counts = [
            'pending'  => Review::where('status', ReviewStatus::Pending->value)->count(),
            'approved' => Review::where('status', ReviewStatus::Approved->value)->count(),
            'rejected' => Review::where('status', ReviewStatus::Rejected->value)->count(),
            'reported' => Review::has('reports')->count(),
        ];

        return view('admin.reviews.index', compact('reviews', 'filters', 'counts'));
    }

    /**
     * Approve a customer review.
     */
    public function approve(Review $review): RedirectResponse
    {
        Gate::authorize('moderate', Review::class);

        $this->reviewService->approveReview($review, auth()->id());

        return redirect()->back()->with('success', "Review #{$review->id} approved and published.");
    }

    /**
     * Reject a customer review with a mandatory reason.
     */
    public function reject(Request $request, Review $review): RedirectResponse
    {
        Gate::authorize('moderate', Review::class);

        $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $this->reviewService->rejectReview($review, $request->input('reason'), auth()->id());

        return redirect()->back()->with('success', "Review #{$review->id} rejected.");
    }

    /**
     * Perform bulk approval or rejection.
     */
    public function bulkModerate(Request $request): RedirectResponse
    {
        Gate::authorize('moderate', Review::class);

        $request->validate([
            'review_ids'   => ['required', 'array'],
            'review_ids.*' => ['integer', 'exists:reviews,id'],
            'action'       => ['required', 'in:approve,reject'],
            'reason'       => ['required_if:action,reject', 'nullable', 'string'],
        ]);

        $ids = $request->input('review_ids', []);
        $action = $request->input('action');
        $reason = $request->input('reason', 'Bulk administrative action.');

        $count = 0;
        foreach ($ids as $id) {
            $review = Review::find($id);
            if ($review) {
                if ($action === 'approve') {
                    $this->reviewService->approveReview($review, auth()->id());
                } else {
                    $this->reviewService->rejectReview($review, $reason, auth()->id());
                }
                $count++;
            }
        }

        return redirect()->back()->with('success', "Successfully processed {$count} review(s).");
    }
}
