<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domains\Payments\Services\PaymentWebhookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class PaymentWebhookController extends Controller
{
    public function __construct(
        private readonly PaymentWebhookService $webhookService,
    ) {}

    /**
     * Handle incoming payment webhooks from the payment gateway.
     */
    public function handle(Request $request): JsonResponse
    {
        try {
            $this->webhookService->handle($request);
            return response()->json([
                'status'  => 'success',
                'message' => 'Payment webhook processed successfully.',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
