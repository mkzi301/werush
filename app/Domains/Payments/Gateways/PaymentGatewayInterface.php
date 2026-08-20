<?php

declare(strict_types=1);

namespace App\Domains\Payments\Gateways;

use App\Domains\Orders\Models\Order;

interface PaymentGatewayInterface
{
    /**
     * Create a payment checkout order with the gateway.
     */
    public function createPayment(Order $order): array;

    /**
     * Capture an authorized payment.
     */
    public function capture(string $providerPaymentId, float $amount): array;

    /**
     * Process a refund on the gateway.
     */
    public function refund(string $providerPaymentId, float $amount, ?string $reason = null): array;

    /**
     * Verify checkout payment callback signature authenticity.
     */
    public function verifySignature(array $attributes): bool;
}
