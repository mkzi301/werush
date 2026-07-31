<x-guest-layout>
    <x-slot name="title">Sign In — WeRush</x-slot>

    <div class="mb-8">
        <h2 class="font-display text-2xl font-light tracking-widest text-[var(--color-gold-400)] uppercase">
            Sign In
        </h2>
        <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
            Access your bespoke customer profile and fragrance vault.
        </p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="card-luxury px-5 py-3 border-l-2 border-[var(--color-gold-500)] mb-5">
            <p class="text-xs tracking-wider text-[var(--color-gold-400)]">{{ session('status') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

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
                   autofocus
                   autocomplete="username"
                   placeholder="alexander@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)]">
                    Password
                </label>
                @if (Route::has('password.request'))
                    <a class="text-[0.65rem] text-[var(--color-gold-500)] hover:text-[var(--color-gold-300)] transition-colors tracking-wide underline"
                       href="{{ route('password.request') }}">
                        Forgot Password?
                    </a>
                @endif
            </div>
            <input id="password"
                   class="input-luxury"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me"
                   name="remember"
                   type="checkbox"
                   class="w-4 h-4 rounded-[2px] bg-[var(--color-obsidian-800)] border border-[rgba(212,160,23,0.2)] text-[var(--color-gold-500)] focus:ring-0 focus:ring-offset-0 focus:outline-none">
            <label for="remember_me" class="ml-2.5 text-xs text-[var(--color-obsidian-400)] tracking-wide select-none">
                Remember my session
            </label>
        </div>

        <div class="pt-4 flex flex-col gap-4">
            <button type="submit" class="btn-gold w-full">
                Sign In
            </button>

            <div class="text-center">
                <a class="text-xs text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] transition-colors tracking-wide underline"
                   href="{{ route('register') }}">
                    New client? Create an account
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>
