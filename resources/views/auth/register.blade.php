<x-guest-layout>
    <x-slot name="title">Register — WeRush</x-slot>

    <div class="mb-8">
        <h2 class="font-display text-2xl font-light tracking-widest text-[var(--color-gold-400)] uppercase">
            Create Account
        </h2>
        <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
            Join WeRush Luxury Fragrance House to manage your bespoke collection.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                Full Name
            </label>
            <input id="name"
                   class="input-luxury"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="e.g. Alexander Mercer">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                Email Address
            </label>
            <input id="email"
                   class="input-luxury"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="username"
                   placeholder="e.g. alexander@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Phone Number -->
        <div>
            <label for="phone" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                Phone Number
            </label>
            <input id="phone"
                   class="input-luxury"
                   type="text"
                   name="phone"
                   value="{{ old('phone') }}"
                   required
                   autocomplete="tel"
                   placeholder="e.g. +91-9876543210">
            <x-input-error :messages="$errors->get('phone')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                Password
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

        <!-- Terms and Conditions -->
        <div class="flex items-start">
            <div class="flex items-center h-5">
                <input id="terms"
                       name="terms"
                       type="checkbox"
                       required
                       class="w-4 h-4 rounded-[2px] bg-[var(--color-obsidian-800)] border border-[rgba(212,160,23,0.2)] text-[var(--color-gold-500)] focus:ring-0 focus:ring-offset-0 focus:outline-none">
            </div>
            <div class="ml-3 text-xs leading-none">
                <label for="terms" class="text-[var(--color-obsidian-400)] tracking-wide">
                    I agree to the
                    <a href="#" class="text-[var(--color-gold-500)] hover:text-[var(--color-gold-300)] transition-colors">Terms of Service</a>
                    and
                    <a href="#" class="text-[var(--color-gold-500)] hover:text-[var(--color-gold-300)] transition-colors">Privacy Policy</a>.
                </label>
            </div>
        </div>
        <x-input-error :messages="$errors->get('terms')" class="mt-1" />

        <div class="pt-4 flex flex-col gap-4">
            <button type="submit" class="btn-gold w-full">
                Register
            </button>

            <div class="text-center">
                <a class="text-xs text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] transition-colors tracking-wide underline"
                   href="{{ route('login') }}">
                    Already registered? Sign In
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>
