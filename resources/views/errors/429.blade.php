<x-app-layout>
    <x-slot name="title">Too Many Requests — WeRush</x-slot>

    <div class="min-h-[70vh] flex flex-col items-center justify-center text-center px-6 py-24">
        <span class="text-[0.65rem] tracking-[0.4em] uppercase text-[var(--color-gold-500)] font-bold mb-4">Error 429</span>
        <h1 class="font-display text-3xl sm:text-4xl font-light tracking-[0.2em] uppercase text-white mb-6">Fragrance Limit Exceeded</h1>
        <div class="divider-gold mb-6"></div>
        <p class="text-xs sm:text-sm text-[var(--color-obsidian-300)] font-light max-w-md mx-auto mb-10 leading-relaxed">
            You have executed too many requests in a short duration. Please wait a brief moment before checking catalog.
        </p>
        <a href="{{ route('home') }}" class="btn-gold">Boutique Catalog</a>
    </div>
</x-app-layout>
