<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Domains\User\Services\UserService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
    ) {}

    /**
     * Update customer profile details (Name, Phone).
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-()]+$/'],
        ]);

        $this->userService->updateProfile($user, $validated);

        \App\Services\ActivityLoggerService::log('profile_update', $user->id, 'Updated profile details (name/phone).');

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Update customer account password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', Password::defaults()->min(8)->letters()->mixedCase()->numbers()->symbols(), 'confirmed'],
        ]);

        $this->userService->updatePassword($user, $validated['password']);

        // Logout from all other sessions/devices after password change
        Auth::logoutOtherDevices($validated['password']);

        \App\Services\ActivityLoggerService::log('password_change', $user->id, 'Updated account password.');

        return redirect()->back()->with('success', 'Password updated successfully and other sessions terminated.');
    }

    /**
     * Terminate sessions on all other devices.
     */
    public function logoutOtherDevices(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        Auth::logoutOtherDevices($validated['current_password']);

        \App\Services\ActivityLoggerService::log('logout_other_devices', $user->id, 'Terminated sessions on all other devices.');

        return redirect()->back()->with('success', 'Logged out of all other sessions.');
    }

    /**
     * Permanently/soft delete the user account.
     */
    public function deleteAccount(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'confirm_password' => ['required', 'current_password'],
        ]);

        \App\Services\ActivityLoggerService::log('account_deletion', $user->id, 'Deleted user account.');

        // Update status to deleted
        $user->update(['status' => \App\Enums\UserStatus::Deleted]);

        // Soft delete the user
        $user->delete();

        // Log out the user
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Your account has been deleted.');
    }
}
