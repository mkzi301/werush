<?php

declare(strict_types=1);

namespace App\Domains\Payments\Gateways;

use App\Domains\Orders\Models\Order;
use Illuminate\Support\Str;

class MockPaymentGateway implements PaymentGatewayInterface
{
    public function createPayment(Order $order): array
    {
        return [
            'provider_order_id' => 'mock_order_' . Str::random(12),
            'amount'            => (float) $order->total,
            'currency'          => 'INR',
            'status'            => 'created',
        ];
    }

    public function capture(string $providerPaymentId, float $amount): array
    {
        return [
            'status'              => 'captured',
            'provider_payment_id' => $providerPaymentId,
            'method'              => 'card',
            'gateway_response'    => [
                'mock'             => true,
                'status'           => 'captured',
                'captured_amount'  => $amount,
                'captured_at'      => now()->toIso8601String(),
            ],
        ];
    }

    public function refund(string $providerPaymentId, float $amount, ?string $reason = null): array
    {
        return [
            'status'              => 'refunded',
            'provider_payment_id' => $providerPaymentId,
            'gateway_response'    => [
                'mock'             => true,
                'status'           => 'refunded',
                'refunded_amount'  => $amount,
                'reason'           => $reason ?? 'No reason provided',
                'refunded_at'      => now()->toIso8601String(),
            ],
        ];
    }

    public function verifySignature(array $attributes): bool
    {
        // For Mock Gateway, signature verify is a dry-run check
        return isset($attributes['signature']) && $attributes['signature'] === 'mock_valid_signature';
    }
}
