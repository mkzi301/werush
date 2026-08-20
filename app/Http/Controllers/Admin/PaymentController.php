<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Payments\Models\Payment;
use App\Domains\Payments\Services\PaymentService;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
    ) {}

    /**
     * Display a listing of client payments with search filters.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'provider', 'date_from', 'date_to', 'sort', 'direction']);

        $query = Payment::with(['order.user']);

        // Search query
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('payment_id', 'like', "%{$search}%")
                  ->orWhere('transaction_reference', 'like', "%{$search}%")
                  ->orWhere('provider_payment_id', 'like', "%{$search}%")
                  ->orWhere('provider_order_id', 'like', "%{$search}%")
                  ->orWhereHas('order.user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Status
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Provider
        if (! empty($filters['provider'])) {
            $query->where('provider', $filters['provider']);
        }

        // Dates
        if (! empty($filters['date_from'])) {
            $query->where('created_at', '>=', Carbon::parse($filters['date_from'])->startOfDay());
        }
        if (! empty($filters['date_to'])) {
            $query->where('created_at', '<=', Carbon::parse($filters['date_to'])->endOfDay());
        }

        // Sorting
        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        $validSorts = ['created_at', 'amount', 'status'];

        if (in_array($sort, $validSorts, true)) {
            $query->orderBy($sort, $direction === 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $payments = $query->paginate(15);

        // SQL aggregates for stats boxes
        $stats = Payment::selectRaw("
            COUNT(*) as total_count,
            SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as total_captured,
            SUM(CASE WHEN status = 'refunded' THEN amount ELSE 0 END) as total_refunded,
            COUNT(CASE WHEN status = 'failed' THEN 1 END) as failed_count
        ")->first();

        return view('admin.payments.index', compact('payments', 'stats', 'filters'));
    }

    /**
     * Display payment details page, histories, and logs.
     */
    public function show(int $id): View
    {
        $payment = Payment::with(['order.user', 'histories.user'])->findOrFail($id);

        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Handle payment refund request.
     */
    public function refund(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $payment = Payment::findOrFail($id);

        try {
            $this->paymentService->processRefund($payment, $request->input('reason'));

            return redirect()->back()->with('success', 'Refund has been successfully processed on gateway.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Refund request failed: ' . $e->getMessage());
        }
    }
}
