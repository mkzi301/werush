<?php

declare(strict_types=1);

namespace App\Domains\Payments\Verifiers;

use Illuminate\Http\Request;

class RazorpayWebhookVerifier implements WebhookVerifierInterface
{
    public function verify(Request $request): bool
    {
        // Empty placeholder for Razorpay signature HMAC-SHA256 headers matching
        return false;
    }
}
