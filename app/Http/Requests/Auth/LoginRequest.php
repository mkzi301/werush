<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            // Hit rate limiter with 300 seconds decay (5 minutes)
            RateLimiter::hit($this->throttleKey(), 300);

            // Log failed login attempt
            \App\Services\ActivityLoggerService::log('failed_login', null, "Failed login attempt for email: " . $this->string('email'));

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // Get the authenticated user
        $user = Auth::user();

        // Check if user is suspended or inactive
        if ($user->isSuspended() || ! $user->is_active) {
            Auth::logout();
            RateLimiter::hit($this->throttleKey(), 300);
            
            \App\Services\ActivityLoggerService::log('failed_login', $user->id, 'Attempted login to suspended account.');

            throw ValidationException::withMessages([
                'email' => 'Your account has been suspended. Please contact support.',
            ]);
        }

        // Check if user is deleted
        if ($user->isDeletedStatus() || $user->trashed()) {
            Auth::logout();
            
            \App\Services\ActivityLoggerService::log('failed_login', $user->id, 'Attempted login to soft-deleted account.');

            throw ValidationException::withMessages([
                'email' => 'Your account has been deleted.',
            ]);
        }

        // Clear rate limit on successful authentication
        RateLimiter::clear($this->throttleKey());

        // Log successful login
        \App\Services\ActivityLoggerService::log('login', $user->id, 'Successfully logged in.');
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());
        
        $minutes = floor($seconds / 60);
        $remSeconds = $seconds % 60;

        $timeString = $minutes > 0 
            ? "{$minutes} minutes and {$remSeconds} seconds" 
            : "{$remSeconds} seconds";

        throw ValidationException::withMessages([
            'email' => "Too many login attempts. Please try again in {$timeString}.",
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
