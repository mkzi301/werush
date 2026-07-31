<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Orders\Services\OrderService;
use App\Http\Controllers\Controller;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
    ) {}

    /**
     * Display a listing of all customer orders in admin panel.
     */
    public function index(): View
    {
        $orders = $this->orderService->getAllOrdersForAdmin();

        return view('admin.orders.index', compact('orders'));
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

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order and payment status from admin panel.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'status'         => ['required', 'string', 'in:pending,confirmed,processing,shipped,delivered,cancelled'],
            'payment_status' => ['required', 'string', 'in:pending,paid,failed,refunded'],
        ]);

        $order = $this->orderService->getOrderDetails($id);
        if (! $order) {
            abort(404, 'Order not found.');
        }

        $order->update([
            'status'         => OrderStatus::from($request->input('status')),
            'payment_status' => PaymentStatus::from($request->input('payment_status')),
        ]);

        return redirect()->back()->with('success', 'Order status updated successfully.');
    }
}
