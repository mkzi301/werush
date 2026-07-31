<x-guest-layout>
    <x-slot name="title">Create New Password — WeRush</x-slot>

    <div class="mb-8">
        <h2 class="font-display text-2xl font-light tracking-widest text-[var(--color-gold-400)] uppercase">
            Create Password
        </h2>
        <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
            Choose a secure new password for your WeRush account.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                Email Address
            </label>
            <input id="email"
                   class="input-luxury"
                   type="email"
                   name="email"
                   value="{{ old('email', $request->email) }}"
                   required
                   autofocus
                   autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                New Password
            </label>
            <input id="password"
                   class="input-luxury"
                   type="password"
                   name="password"
                   required
                   autocomplete="new-password"
                   placeholder="Minimum 8 characters">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                Confirm Password
            </label>
            <input id="password_confirmation"
                   class="input-luxury"
                   type="password"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="Retype password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <div class="pt-4">
            <button type="submit" class="btn-gold w-full">
                {{ __('Reset Password') }}
            </button>
        </div>
    </form>
</x-guest-layout>
