<?php

declare(strict_types=1);

namespace App\Domains\Payments\Verifiers;

use Illuminate\Http\Request;

interface WebhookVerifierInterface
{
    /**
     * Verify the authenticity of the incoming webhook request signature.
     */
    public function verify(Request $request): bool;
}
