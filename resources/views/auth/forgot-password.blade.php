<x-guest-layout>
    <x-slot name="title">Reset Password Link — WeRush</x-slot>

    <div class="mb-8">
        <h2 class="font-display text-2xl font-light tracking-widest text-[var(--color-gold-400)] uppercase">
            Reset Password
        </h2>
        <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
            Request a secure password recovery link for your account.
        </p>
    </div>

    <div class="mb-6 text-xs text-[var(--color-obsidian-300)] leading-relaxed tracking-wide">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="card-luxury px-5 py-3 border-l-2 border-[var(--color-gold-500)] mb-6 animate-fade-in-up">
            <p class="text-xs tracking-wider text-[var(--color-gold-400)]">{{ session('status') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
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
                   placeholder="alexander@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="pt-4 flex flex-col gap-4">
            <button type="submit" class="btn-gold w-full">
                {{ __('Email Password Reset Link') }}
            </button>

            <div class="text-center">
                <a class="text-xs text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] transition-colors tracking-wide underline"
                   href="{{ route('login') }}">
                    Remembered? Sign In
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>
