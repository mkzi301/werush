<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Domains\User\Models\Address;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /**
     * Store a new shipping address.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label'          => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:100'],
            'phone'          => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-()]+$/'],
            'line1'          => ['required', 'string', 'max:255'],
            'line2'          => ['nullable', 'string', 'max:255'],
            'city'           => ['required', 'string', 'max:100'],
            'state'          => ['required', 'string', 'max:100'],
            'postal_code'    => ['required', 'string', 'max:20'],
            'country'        => ['required', 'string', 'max:100'],
            'is_default'     => ['nullable', 'boolean'],
        ]);

        $userId = auth()->id();

        // If is_default is checked, clear other default addresses for user
        $isDefault = (bool) ($validated['is_default'] ?? false);
        if ($isDefault) {
            Address::where('user_id', $userId)->update(['is_default' => false]);
        }

        $address = Address::create(array_merge($validated, [
            'user_id'    => $userId,
            'is_default' => $isDefault,
        ]));

        \App\Services\ActivityLoggerService::log('address_create', $userId, "Created shipping address: {$address->label}");

        return redirect()->back()->with('success', 'New delivery address saved.');
    }

    /**
     * Remove a shipping address.
     */
    public function destroy(int $id): RedirectResponse
    {
        $address = Address::findOrFail($id);
        
        \Illuminate\Support\Facades\Gate::authorize('delete', $address);

        $address->delete();

        \App\Services\ActivityLoggerService::log('address_delete', auth()->id(), "Deleted shipping address: {$address->label}");

        return redirect()->back()->with('success', 'Address deleted successfully.');
    }
}
