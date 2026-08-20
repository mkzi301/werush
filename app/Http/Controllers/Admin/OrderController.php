<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Orders\Services\OrderService;
use App\Http\Controllers\Controller;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\Courier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
    ) {}

    /**
     * Display a paginated listing of all customer orders in admin panel with filters and stats.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'payment_status', 'date_from', 'date_to', 'sort', 'direction']);
        
        $orders = $this->orderService->getPaginatedOrdersForAdmin($filters, 15);
        $statistics = $this->orderService->getOrderStatistics();

        return view('admin.orders.index', compact('orders', 'statistics', 'filters'));
    }

    /**
     * Display detailed order view in admin panel.
     */
    public function show(int $id): View
    {
        $order = $this->orderService->getOrderDetails($id);

        if (! $order) {
            abort(404, 'Order not found.');
        }

        $order->load(['histories.user']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order and payment status from admin panel.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'status'         => ['required', 'string', 'in:pending,confirmed,paid,processing,packed,shipped,delivered,cancelled,refunded'],
            'payment_status' => ['required', 'string', 'in:pending,paid,failed,refunded'],
            'internal_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = $this->orderService->getOrderDetails($id);
        if (! $order) {
            abort(404, 'Order not found.');
        }

        try {
            $this->orderService->updateOrderStatusAndPaymentStatus(
                $order,
                OrderStatus::from($request->input('status')),
                PaymentStatus::from($request->input('payment_status')),
                $request->input('internal_notes')
            );

            return redirect()->back()->with('success', 'Order status updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update status: ' . $e->getMessage());
        }
    }

    /**
     * Assign courier and waybill tracking details to an order.
     */
    public function updateTracking(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'courier'         => ['required', 'string', \Illuminate\Validation\Rule::enum(Courier::class)],
            'tracking_number' => ['required', 'string', 'max:100'],
        ]);

        $order = $this->orderService->getOrderDetails($id);
        if (! $order) {
            abort(404, 'Order not found.');
        }

        try {
            $this->orderService->updateTracking(
                $order,
                $request->input('courier'),
                $request->input('tracking_number')
            );

            return redirect()->back()->with('success', 'TrackingWaybill allocated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update tracking: ' . $e->getMessage());
        }
    }

    /**
     * Perform bulk status transition for selected orders.
     */
    public function bulkUpdate(Request $request): RedirectResponse
    {
        $request->validate([
            'order_ids'      => ['required', 'array'],
            'order_ids.*'    => ['integer'],
            'status'         => ['required', 'string', 'in:pending,confirmed,paid,processing,packed,shipped,delivered,cancelled,refunded'],
            'internal_notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $count = $this->orderService->bulkUpdateStatus(
                $request->input('order_ids'),
                $request->input('status'),
                $request->input('internal_notes')
            );

            return redirect()->back()->with('success', "Successfully updated {$count} orders.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Bulk status update failed: ' . $e->getMessage());
        }
    }
}
