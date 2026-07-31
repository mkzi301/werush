<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            $request->user()->update([
                'status' => \App\Enums\UserStatus::Active
            ]);
            event(new Verified($request->user()));
            \App\Services\ActivityLoggerService::log('email_verification', $request->user()->id, 'Verified email address.');
        }

        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }
}
