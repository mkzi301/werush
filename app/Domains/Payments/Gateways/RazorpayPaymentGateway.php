<?php

declare(strict_types=1);

namespace App\Domains\Payments\Gateways;

use App\Domains\Orders\Models\Order;
use RuntimeException;

class RazorpayPaymentGateway implements PaymentGatewayInterface
{
    public function createPayment(Order $order): array
    {
        throw new RuntimeException('Razorpay gateway is under verification and is currently inactive.');
    }

    public function capture(string $providerPaymentId, float $amount): array
    {
        throw new RuntimeException('Razorpay gateway is under verification and is currently inactive.');
    }

    public function refund(string $providerPaymentId, float $amount, ?string $reason = null): array
    {
        throw new RuntimeException('Razorpay gateway is under verification and is currently inactive.');
    }

    public function verifySignature(array $attributes): bool
    {
        return false;
    }
}
