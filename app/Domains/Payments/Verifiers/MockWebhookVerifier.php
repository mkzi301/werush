<?php

declare(strict_types=1);

namespace App\Domains\Payments\Verifiers;

use Illuminate\Http\Request;

class MockWebhookVerifier implements WebhookVerifierInterface
{
    public function verify(Request $request): bool
    {
        // Accept mock signature via header or request payload attribute
        return $request->header('X-Mock-Signature') === 'mock_secret_webhook'
            || $request->input('signature') === 'mock_secret_webhook';
    }
}
