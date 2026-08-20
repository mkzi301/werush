<?php

declare(strict_types=1);

namespace App\Domains\Payments\Services;

use App\Domains\Orders\Models\Order;
use App\Domains\Payments\Gateways\PaymentGatewayInterface;
use App\Domains\Payments\Models\Payment;
use App\Enums\PaymentStatus;
use App\Notifications\PaymentCancelledNotification;
use App\Notifications\PaymentFailedNotification;
use App\Notifications\PaymentRefundedNotification;
use App\Notifications\PaymentSuccessfulNotification;
use App\Services\ActivityLoggerService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
    ) {}

    /**
     * Create a new payment record for an order.
     */
    public function createPayment(Order $order): Payment
    {
        return DB::transaction(function () use ($order) {
            // Generate unique transactional reference values
            $paymentId = 'PAY-' . Str::uuid()->toString();
            $txnRef = 'TXN-' . date('Ymd') . '-' . strtoupper(Str::random(8));

            // Call gateway to register the order
            $gatewayResponse = $this->gateway->createPayment($order);

            $payment = Payment::create([
                'payment_id'            => $paymentId,
                'order_id'              => $order->id,
                'provider'              => config('payment.default'),
                'provider_payment_id'   => null,
                'provider_order_id'     => $gatewayResponse['provider_order_id'] ?? null,
                'amount'                => (float) $order->total,
                'currency'              => 'INR',
                'status'                => PaymentStatus::Pending,
                'method'                => null,
                'gateway_response'      => $gatewayResponse,
                'transaction_reference' => $txnRef,
            ]);

            // Initial audit log
            $payment->histories()->create([
                'user_id'     => auth()->id() ?? $order->user_id,
                'from_status' => PaymentStatus::Pending,
                'to_status'   => PaymentStatus::Pending,
                'notes'       => 'Payment checkout session initialized.',
            ]);

            return $payment;
        });
    }

    /**
     * Complete a payment successfully and update order status.
     * Concurrency-safe to prevent duplicate ingestion.
     */
    public function processSuccess(Payment $payment, array $data): void
    {
        DB::transaction(function () use ($payment, $data) {
            $payment = Payment::lockForUpdate()->find($payment->id);

            // Avoid double ingestion processing
            if ($payment->status === PaymentStatus::Paid) {
                return;
            }

            $oldStatus = $payment->status;
            $newStatus = PaymentStatus::Paid;

            $payment->update([
                'status'              => $newStatus,
                'provider_payment_id' => $data['provider_payment_id'] ?? $payment->provider_payment_id,
                'method'              => $data['method'] ?? $payment->method ?? 'card',
                'gateway_response'    => array_merge($payment->gateway_response ?? [], $data),
                'paid_at'             => now(),
            ]);

            // Record transaction history log
            $payment->histories()->create([
                'user_id'     => auth()->id() ?? $payment->order->user_id,
                'from_status' => $oldStatus,
                'to_status'   => $newStatus,
                'notes'       => 'Gateway payment processed successfully.',
            ]);

            // Integrate with Order transition
            $orderService = app(\App\Domains\Orders\Services\OrderService::class);
            $orderService->updateOrderStatusAndPaymentStatus(
                $payment->order,
                \App\Enums\OrderStatus::Paid,
                \App\Enums\PaymentStatus::Paid,
                'Payment processed and confirmed.'
            );

            // Queue notifications
            $user = $payment->order->user;
            if ($user) {
                $user->notify(new PaymentSuccessfulNotification($payment));
            }

            // System Log
            ActivityLoggerService::log(
                'payment_success',
                $payment->order->user_id,
                "Payment of ₹{$payment->amount} captured for Order #{$payment->order->order_number} via reference {$payment->transaction_reference}"
            );
        });
    }

    /**
     * Mark payment as failed.
     */
    public function processFailure(Payment $payment, string $reason): void
    {
        DB::transaction(function () use ($payment, $reason) {
            $payment = Payment::lockForUpdate()->find($payment->id);

            // Paid/refunded transactions cannot transition to failed
            if (in_array($payment->status, [PaymentStatus::Paid, PaymentStatus::Refunded], true)) {
                return;
            }

            $oldStatus = $payment->status;
            $newStatus = PaymentStatus::Failed;

            $payment->update([
                'status'         => $newStatus,
                'failure_reason' => $reason,
                'gateway_response' => array_merge($payment->gateway_response ?? [], ['failure_reason' => $reason]),
            ]);

            // Audit
            $payment->histories()->create([
                'user_id'     => auth()->id() ?? $payment->order->user_id,
                'from_status' => $oldStatus,
                'to_status'   => $newStatus,
                'notes'       => "Payment failure logged: {$reason}",
            ]);

            // Queue notifications
            $user = $payment->order->user;
            if ($user) {
                $user->notify(new PaymentFailedNotification($payment, $reason));
            }

            // Activity Log
            ActivityLoggerService::log(
                'payment_failure',
                $payment->order->user_id,
                "Failed payment checkout session for Order #{$payment->order->order_number}. Reason: {$reason}"
            );
        });
    }

    /**
     * Mark payment as cancelled.
     */
    public function processCancel(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $payment = Payment::lockForUpdate()->find($payment->id);

            if (in_array($payment->status, [PaymentStatus::Paid, PaymentStatus::Refunded], true)) {
                return;
            }

            $oldStatus = $payment->status;
            $newStatus = PaymentStatus::Cancelled;

            $payment->update([
                'status' => $newStatus,
            ]);

            // Audit log
            $payment->histories()->create([
                'user_id'     => auth()->id() ?? $payment->order->user_id,
                'from_status' => $oldStatus,
                'to_status'   => $newStatus,
                'notes'       => 'Payment cancelled by customer.',
            ]);

            // Transition Order status if appropriate
            $orderService = app(\App\Domains\Orders\Services\OrderService::class);
            $orderService->updateOrderStatusAndPaymentStatus(
                $payment->order,
                \App\Enums\OrderStatus::Cancelled,
                \App\Enums\PaymentStatus::Cancelled,
                'Checkout cancelled by the user.'
            );

            // Queue notifications
            $user = $payment->order->user;
            if ($user) {
                $user->notify(new PaymentCancelledNotification($payment));
            }

            // Activity Log
            ActivityLoggerService::log(
                'payment_cancellation',
                $payment->order->user_id,
                "Cancelled payment session for Order #{$payment->order->order_number}"
            );
        });
    }

    /**
     * Process refund on gateway and update databases.
     * Concurrency-safe to prevent double refunds.
     */
    public function processRefund(Payment $payment, ?string $reason = null): bool
    {
        return DB::transaction(function () use ($payment, $reason) {
            $payment = Payment::lockForUpdate()->find($payment->id);

            // Prevent duplicate refunds
            if ($payment->status === PaymentStatus::Refunded) {
                return false;
            }

            if ($payment->status !== PaymentStatus::Paid) {
                throw new \InvalidArgumentException('Only paid transactions can be refunded.');
            }

            // Execute refund operation on active provider gateway
            $gatewayResult = $this->gateway->refund(
                $payment->provider_payment_id ?? $payment->payment_id,
                (float) $payment->amount,
                $reason
            );

            $oldStatus = $payment->status;
            $newStatus = PaymentStatus::Refunded;

            $payment->update([
                'status'           => $newStatus,
                'refunded_at'      => now(),
                'gateway_response' => array_merge($payment->gateway_response ?? [], $gatewayResult),
            ]);

            // Record to history
            $payment->histories()->create([
                'user_id'     => auth()->id(),
                'from_status' => $oldStatus,
                'to_status'   => $newStatus,
                'notes'       => "Refund issued. Reason: {$reason}",
            ]);

            // Transition Order status to Refunded (restores stock)
            $orderService = app(\App\Domains\Orders\Services\OrderService::class);
            $orderService->updateOrderStatusAndPaymentStatus(
                $payment->order,
                \App\Enums\OrderStatus::Refunded,
                \App\Enums\PaymentStatus::Refunded,
                "Order fully refunded. Notes: {$reason}"
            );

            // Queue notifications
            $user = $payment->order->user;
            if ($user) {
                $user->notify(new PaymentRefundedNotification($payment, $reason));
            }

            // Activity Log
            ActivityLoggerService::log(
                'payment_refund',
                auth()->id(),
                "Issued refund of ₹{$payment->amount} for Order #{$payment->order->order_number}. Reason: {$reason}"
            );

            return true;
        });
    }
}
