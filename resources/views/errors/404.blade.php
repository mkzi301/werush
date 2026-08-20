<x-app-layout>
    <x-slot name="title">Fragrance Not Found — WeRush</x-slot>

    <div class="min-h-[70vh] flex flex-col items-center justify-center text-center px-6 py-24">
        <span class="text-[0.65rem] tracking-[0.4em] uppercase text-[var(--color-gold-500)] font-bold mb-4">Error 404</span>
        <h1 class="font-display text-3xl sm:text-4xl font-light tracking-[0.2em] uppercase text-white mb-6">Lost in Olfactory Senses</h1>
        <div class="divider-gold mb-6"></div>
        <p class="text-xs sm:text-sm text-[var(--color-obsidian-300)] font-light max-w-md mx-auto mb-10 leading-relaxed">
            The fragrance extraction you requested is currently unavailable or has been archived. Let us guide you back to our active collection.
        </p>
        <a href="{{ route('shop.products.index') }}" class="btn-gold">Explore Boutique</a>
    </div>
</x-app-layout>
