<?php

declare(strict_types=1);

namespace App\Domains\Payments\Services;

use App\Domains\Payments\Models\Payment;
use App\Domains\Payments\Verifiers\WebhookVerifierInterface;
use Illuminate\Http\Request;
use RuntimeException;

class PaymentWebhookService
{
    public function __construct(
        private readonly WebhookVerifierInterface $verifier,
        private readonly PaymentService $paymentService,
    ) {}

    /**
     * Parse and ingest verified payment webhook callbacks.
     */
    public function handle(Request $request): void
    {
        if (! $this->verifier->verify($request)) {
            throw new RuntimeException('Signature verification failed for incoming webhook.');
        }

        $event = $request->input('event');
        $payload = $request->input('payload', []);

        // Resolve database Payment via multiple fallback identifiers
        $identifier = $payload['payment_id']
            ?? $payload['provider_order_id']
            ?? $payload['transaction_reference']
            ?? $request->input('payment_id');

        if (! $identifier) {
            throw new RuntimeException('Payment tracking identifier missing in webhook data payload.');
        }

        $payment = Payment::where('payment_id', $identifier)
            ->orWhere('provider_order_id', $identifier)
            ->orWhere('transaction_reference', $identifier)
            ->orWhere('provider_payment_id', $identifier)
            ->first();

        if (! $payment) {
            throw new RuntimeException("Payment record not found for webhook identifier: {$identifier}");
        }

        switch ($event) {
            case 'mock.payment.captured':
            case 'payment.captured':
                $this->paymentService->processSuccess($payment, $payload);
                break;

            case 'mock.payment.failed':
            case 'payment.failed':
                $reason = $payload['failure_reason'] ?? 'Payment transaction failed.';
                $this->paymentService->processFailure($payment, $reason);
                break;

            case 'mock.payment.cancelled':
            case 'payment.cancelled':
                $this->paymentService->processCancel($payment);
                break;

            case 'mock.payment.refunded':
            case 'payment.refunded':
                $reason = $payload['refund_reason'] ?? 'Concierge manual request.';
                $this->paymentService->processRefund($payment, $reason);
                break;

            default:
                // Ignore other events
                break;
        }
    }
}
