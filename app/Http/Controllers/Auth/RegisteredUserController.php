<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

use App\Http\Requests\Auth\RegisterRequest;
use App\Services\ActivityLoggerService;
use App\Enums\UserStatus;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        // Trim and sanitize inputs
        $email = trim(strtolower($request->email));
        $name = trim($request->name);
        $phone = trim($request->phone);

        $user = User::create([
            'name'      => $name,
            'email'     => $email,
            'phone'     => $phone,
            'password'  => Hash::make($request->password),
            'role'      => \App\Enums\UserRole::Customer->value,
            'is_active' => true,
            'status'    => UserStatus::Inactive->value, // Default status pending email verification
        ]);

        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            // Log SMTP/Mail server errors
            logger()->error('Mail delivery failure during registration: ' . $e->getMessage());

            Auth::login($user);
            $request->session()->regenerate();
            \App\Services\ActivityLoggerService::log('registration', $user->id, 'Registered new customer account (Verification email delivery failed).');

            return redirect()->route('verification.notice')
                ->with('warning', 'Your account was created, but we encountered an issue sending the verification link. Please click "Resend Verification Email" to try again.');
        }

        Auth::login($user);

        // Invalidate and regenerate session for security
        $request->session()->regenerate();

        ActivityLoggerService::log('registration', $user->id, 'Registered new customer account.');

        return redirect()->route('verification.notice');
    }
}
