<x-guest-layout>
    <x-slot name="title">Verify Email — WeRush</x-slot>

    <div class="mb-8">
        <h2 class="font-display text-2xl font-light tracking-widest text-[var(--color-gold-400)] uppercase">
            Verify Email
        </h2>
        <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
            Activate your customer profile to begin accessing luxury fragrances.
        </p>
    </div>

    <div class="mb-6 text-xs text-[var(--color-obsidian-300)] leading-relaxed tracking-wide">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="card-luxury px-5 py-3 border-l-2 border-[var(--color-gold-500)] mb-6 animate-fade-in-up">
            <p class="text-xs tracking-wider text-[var(--color-gold-400)]">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </p>
        </div>
    @endif

    @if (session('warning'))
        <div class="card-luxury px-5 py-3 border-l-2 border-yellow-500 mb-6 animate-fade-in-up">
            <p class="text-xs tracking-wider text-yellow-400">
                {{ session('warning') }}
            </p>
        </div>
    @endif

    @if (session('error'))
        <div class="card-luxury px-5 py-3 border-l-2 border-red-500 mb-6 animate-fade-in-up">
            <p class="text-xs tracking-wider text-red-400">
                {{ session('error') }}
            </p>
        </div>
    @endif

    <div class="space-y-4 pt-4 border-t border-[rgba(212,160,23,0.1)]">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-gold w-full">
                {{ __('Resend Verification Email') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-xs text-[var(--color-obsidian-400)] hover:text-red-400 transition-colors tracking-wide underline">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
