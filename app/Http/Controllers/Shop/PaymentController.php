<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Domains\Orders\Models\Order;
use App\Domains\Payments\Models\Payment;
use App\Domains\Payments\Services\PaymentService;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
    ) {}

    /**
     * Show checkout payment execution page.
     */
    public function pay(int $orderId): View|RedirectResponse
    {
        $order = Order::with('payments')->findOrFail($orderId);
        Gate::authorize('view', $order);

        // Checkout is already completed
        if ($order->payment_status === PaymentStatus::Paid) {
            return redirect()->route('shop.orders.show', $order->id)
                ->with('success', 'Order has already been paid successfully.');
        }

        // Get latest active payment or create new checkout attempt
        $payment = $order->payments->first();

        if (! $payment || in_array($payment->status, [PaymentStatus::Failed, PaymentStatus::Cancelled], true)) {
            $payment = $this->paymentService->createPayment($order);
        }

        return view('shop.payments.pay', compact('order', 'payment'));
    }

    /**
     * Simulate customer successful callback callback action.
     */
    public function mockSuccess(string $paymentId): RedirectResponse
    {
        $payment = Payment::where('payment_id', $paymentId)->firstOrFail();
        Gate::authorize('view', $payment->order);

        try {
            $this->paymentService->processSuccess($payment, [
                'provider_payment_id' => 'mock_pay_' . Str::random(12),
                'method'              => 'card',
                'signature'           => 'mock_valid_signature',
            ]);

            return redirect()->route('shop.orders.show', $payment->order_id)
                ->with('success', 'Mock payment completed successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Mock payment processing failed: ' . $e->getMessage());
        }
    }

    /**
     * Simulate customer failure callback action.
     */
    public function mockFail(string $paymentId): RedirectResponse
    {
        $payment = Payment::where('payment_id', $paymentId)->firstOrFail();
        Gate::authorize('view', $payment->order);

        try {
            $this->paymentService->processFailure($payment, 'Customer payment declined by simulated mock bank.');

            return redirect()->route('shop.orders.show', $payment->order_id)
                ->with('error', 'Simulated mock payment failure logged successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Mock failure logging failed: ' . $e->getMessage());
        }
    }

    /**
     * Simulate customer cancellation callback action.
     */
    public function mockCancel(string $paymentId): RedirectResponse
    {
        $payment = Payment::where('payment_id', $paymentId)->firstOrFail();
        Gate::authorize('view', $payment->order);

        try {
            $this->paymentService->processCancel($payment);

            return redirect()->route('shop.orders.show', $payment->order_id)
                ->with('warning', 'Checkout session cancelled by client.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Mock cancellation logging failed: ' . $e->getMessage());
        }
    }

    /**
     * Retry failed checkouts with a new payment session.
     */
    public function retry(string $paymentId): RedirectResponse
    {
        $payment = Payment::where('payment_id', $paymentId)->firstOrFail();
        Gate::authorize('view', $payment->order);

        if (! in_array($payment->status, [PaymentStatus::Failed, PaymentStatus::Cancelled], true)) {
            return redirect()->route('shop.payments.pay', $payment->order_id);
        }

        try {
            $newPayment = $this->paymentService->createPayment($payment->order);

            return redirect()->route('shop.payments.pay', $payment->order_id);
        } catch (\Exception $e) {
            return redirect()->route('shop.orders.show', $payment->order_id)
                ->with('error', 'Could not create new payment retry session: ' . $e->getMessage());
        }
    }

    /**
     * Display logged customer payment history list.
     */
    public function history(): View
    {
        $payments = Payment::whereHas('order', function ($q) {
            $q->where('user_id', auth()->id());
        })
        ->with('order')
        ->orderByDesc('created_at')
        ->paginate(15);

        return view('shop.payments.history', compact('payments'));
    }
}
