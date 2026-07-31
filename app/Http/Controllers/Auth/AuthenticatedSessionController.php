<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = auth()->user();

        // Extract session cart before regenerating session
        $sessionCart = session()->get('cart', []);

        $request->session()->regenerate();

        // Merge guest cart items into customer's database cart
        if (! empty($sessionCart)) {
            $cartService = app(\App\Domains\Shop\Services\CartService::class);
            foreach ($sessionCart as $variantId => $qty) {
                try {
                    $cartService->add((int) $user->id, (int) $variantId, (int) $qty);
                } catch (\Throwable $e) {
                    // Fail silently for individual items (e.g. stock limits or product changes)
                }
            }
            session()->forget('cart');
        }

        \App\Services\ActivityLoggerService::log('login', $user->id, 'Successfully logged in.');

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            \App\Services\ActivityLoggerService::log('logout', Auth::id(), 'Successfully logged out.');
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
