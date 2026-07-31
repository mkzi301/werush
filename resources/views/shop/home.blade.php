<x-app-layout>
    <x-slot name="title">WeRush — Luxury Fragrance House</x-slot>

    {{-- ================================================================
         Hero Section
    ================================================================ --}}
    <section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden bg-black py-20 px-6">
        {{-- Luxury abstract backdrop (CSS/HTML only) --}}
        <div class="absolute inset-0 opacity-20 pointer-events-none">
            <div class="absolute -top-1/4 -left-1/4 w-[600px] h-[600px] rounded-full filter blur-[120px]" style="background: radial-gradient(circle, var(--color-gold-900) 0%, transparent 70%);"></div>
            <div class="absolute -bottom-1/4 -right-1/4 w-[600px] h-[600px] rounded-full filter blur-[120px]" style="background: radial-gradient(circle, var(--color-gold-900) 0%, transparent 70%);"></div>
        </div>

        {{-- Luxury geometric frame ornament --}}
        <div class="absolute inset-8 border border-[rgba(212,160,23,0.08)] pointer-events-none hidden lg:block">
            <div class="absolute top-0 left-8 right-8 h-px bg-gradient-to-r from-transparent via-[rgba(212,160,23,0.3)] to-transparent"></div>
            <div class="absolute bottom-0 left-8 right-8 h-px bg-gradient-to-r from-transparent via-[rgba(212,160,23,0.3)] to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto text-center animate-fade-in-up">
            <span class="text-[0.65rem] tracking-[0.4em] uppercase text-[var(--color-gold-500)] font-semibold mb-6 block">
                Introducing the Autumn collection
            </span>

            <h1 class="font-display text-4xl sm:text-6xl lg:text-7xl font-light tracking-[0.2em] text-gold-gradient uppercase leading-tight mb-8">
                The Art of Invisible Luxury
            </h1>

            <div class="divider-gold mb-8"></div>

            <p class="font-display text-lg sm:text-xl font-light italic max-w-xl mx-auto mb-12 text-[var(--color-obsidian-300)] leading-relaxed">
                "A fragrance announces your arrival and delays your departure." Explore our collection of rare, hand-crafted extraits and parfums.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('shop.products.index') }}" class="btn-gold w-full sm:w-auto">
                    Explore Collection
                </a>
                <a href="#featured" class="btn-ghost w-full sm:w-auto">
                    View Bestsellers
                </a>
            </div>
        </div>
    </section>

    {{-- ================================================================
         Featured Perfumes Section
    ================================================================ --}}
    <section id="featured" class="py-24 max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">
                Hand-Selected Favorites
            </span>
            <h2 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase">
                Featured Perfumes
            </h2>
            <div class="divider-gold mt-4"></div>
        </div>

        @if ($featuredProducts->isEmpty())
            <div class="card-luxury p-12 text-center max-w-md mx-auto">
                <p class="text-sm text-[var(--color-obsidian-400)]">No products currently featured.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($featuredProducts as $product)
                    <article class="card-luxury flex flex-col h-full overflow-hidden group">
                        {{-- Image / Placeholder --}}
                        <div class="relative aspect-[3/4] bg-[var(--color-obsidian-900)] flex items-center justify-center p-6 border-b border-[rgba(212,160,23,0.08)] overflow-hidden">
                            @if ($product->primary_image)
                                <img src="{{ $product->primary_image->thumbnail_url }}"
                                     alt="{{ $product->primary_image->alt_text ?? $product->name }}"
                                     class="object-contain max-h-full max-w-full transition-transform duration-700 group-hover:scale-105"
                                     loading="lazy">
                            @else
                                {{-- Luxury fallback SVG graphic representing a perfume bottle --}}
                                <svg class="w-20 h-20 text-[var(--color-gold-700)] opacity-40 transition-transform duration-700 group-hover:scale-105"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                          d="M9 3h6M12 3v3M6 8h12v12H6V8zm3 0h6m-5 4v4m4-4v4" />
                                </svg>
                            @endif

                            {{-- Featured Badge --}}
                            @if ($product->is_featured)
                                <span class="absolute top-4 right-4 text-[0.55rem] tracking-[0.2em] uppercase bg-[var(--color-gold-600)] text-[var(--color-obsidian-950)] font-semibold px-2 py-0.5">
                                    Featured
                                </span>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-[0.6rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1">
                                    {{ $product->brand->name ?? 'House Exclusive' }}
                                </p>
                                <h3 class="font-display text-lg font-light tracking-wide text-[var(--color-obsidian-100)] group-hover:text-[var(--color-gold-400)] transition-colors duration-300">
                                    <a href="{{ route('shop.products.show', $product->slug) }}">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                <p class="text-xs text-[var(--color-obsidian-400)] line-clamp-2 mt-2 leading-relaxed">
                                    {{ $product->short_description }}
                                </p>
                            </div>

                            <div class="mt-6 flex items-center justify-between pt-4 border-t border-[rgba(212,160,23,0.06)]">
                                <span class="text-sm font-medium text-[var(--color-gold-300)]">
                                    {{ config('werush.currency.symbol', '₹') }}{{ number_format((float) $product->effective_price, 2) }}
                                </span>
                                <a href="{{ route('shop.products.show', $product->slug) }}"
                                   class="text-[0.65rem] tracking-[0.15em] uppercase font-semibold text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                                    View Details ↗
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ================================================================
         Categories Section
    ================================================================ --}}
    <section class="py-24 bg-[var(--color-obsidian-900)] border-y border-[rgba(212,160,23,0.1)]">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">
                    Fragrance Families
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase">
                    Explore Categories
                </h2>
                <div class="divider-gold mt-4"></div>
            </div>

            @if ($categories->isEmpty())
                <div class="card-luxury p-12 text-center max-w-md mx-auto">
                    <p class="text-sm text-[var(--color-obsidian-400)]">No categories available.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($categories->take(3) as $category)
                        <div class="card-luxury p-8 relative overflow-hidden group min-h-[250px] flex flex-col justify-between">
                            {{-- Geometric backdrop line --}}
                            <div class="absolute -right-10 -bottom-10 w-40 h-40 border border-[rgba(212,160,23,0.05)] rounded-full pointer-events-none group-hover:scale-110 transition-transform duration-700"></div>

                            <div>
                                <h3 class="font-display text-2xl font-light tracking-wider text-gold-gradient mb-4">
                                    {{ $category->name }}
                                </h3>
                                <p class="text-xs text-[var(--color-obsidian-400)] leading-relaxed line-clamp-3">
                                    {{ $category->description }}
                                </p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-[rgba(212,160,23,0.06)]">
                                <a href="{{ route('shop.products.index') }}?category_id={{ $category->id }}"
                                   class="text-[0.65rem] tracking-[0.15em] uppercase font-semibold text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                                    Browse Family &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ================================================================
         Best Sellers Section (Prominent Spotlight Product)
    ================================================================ --}}
    <section class="py-24 max-w-7xl mx-auto px-6 lg:px-8">
        @php
            // Find a spotlight product (use first featured, or fallback to first product)
            $spotlight = $featuredProducts->first() ?? \App\Domains\Shop\Models\Product::first();
        @endphp

        @if ($spotlight)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                {{-- Spotlight Image --}}
                <div class="relative bg-[var(--color-obsidian-900)] aspect-square flex items-center justify-center p-12 border border-[rgba(212,160,23,0.15)] rounded-[4px] overflow-hidden group">
                    <div class="absolute inset-4 border border-[rgba(212,160,23,0.05)] pointer-events-none"></div>

                    @if ($spotlight->primary_image)
                        <img src="{{ $spotlight->primary_image->medium_url }}"
                             alt="{{ $spotlight->name }}"
                             class="object-contain max-h-full max-w-full transition-transform duration-700 group-hover:scale-105">
                    @else
                        <svg class="w-36 h-36 text-[var(--color-gold-700)] opacity-40 transition-transform duration-700 group-hover:scale-105"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                  d="M9 3h6M12 3v3M6 8h12v12H6V8zm3 0h6m-5 4v4m4-4v4" />
                        </svg>
                    @endif
                </div>

                {{-- Spotlight Content --}}
                <div class="space-y-6">
                    <span class="text-[0.6rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block">
                        Spotlight Scent
                    </span>
                    <h2 class="font-display text-4xl sm:text-5xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase leading-tight">
                        {{ $spotlight->name }}
                    </h2>
                    <p class="text-xs tracking-[0.25em] uppercase text-[var(--color-gold-400)]">
                        By {{ $spotlight->brand->name ?? 'Maison Exclusive' }} &bull; {{ $spotlight->category->name ?? 'Signature Extrait' }}
                    </p>

                    <div class="h-px bg-gradient-to-r from-[rgba(212,160,23,0.3)] to-transparent w-full"></div>

                    <p class="text-sm text-[var(--color-obsidian-300)] leading-relaxed font-light">
                        {{ $spotlight->description }}
                    </p>

                    <div class="flex items-center gap-6 pt-4">
                        <span class="font-display text-2xl text-[var(--color-gold-300)]">
                            {{ config('werush.currency.symbol', '₹') }}{{ number_format((float) $spotlight->effective_price, 2) }}
                        </span>
                        <a href="{{ route('shop.products.show', $spotlight->slug) }}" class="btn-gold">
                            Purchase Scent
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </section>

    {{-- ================================================================
         Brand Showcase
    ================================================================ --}}
    <section class="py-24 bg-[var(--color-obsidian-900)] border-t border-[rgba(212,160,23,0.1)]">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">
                    Curated Houses
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase">
                    Featured Brands
                </h2>
                <div class="divider-gold mt-4"></div>
            </div>

            @if ($brands->isEmpty())
                <div class="card-luxury p-12 text-center max-w-md mx-auto">
                    <p class="text-sm text-[var(--color-obsidian-400)]">No brands available.</p>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach ($brands->take(4) as $brand)
                        <div class="card-luxury p-8 flex flex-col justify-between items-center text-center min-h-[180px]">
                            <div>
                                <h3 class="font-display text-lg tracking-[0.2em] text-[var(--color-obsidian-200)] uppercase mb-2">
                                    {{ $brand->name }}
                                </h3>
                                <p class="text-[0.65rem] text-[var(--color-obsidian-500)] line-clamp-2 leading-relaxed">
                                    {{ $brand->description }}
                                </p>
                            </div>
                            <a href="{{ route('shop.products.index') }}?brand_id={{ $brand->id }}"
                               class="text-[0.6rem] tracking-[0.25em] uppercase text-[var(--color-gold-500)] hover:text-[var(--color-gold-300)] transition-colors mt-4">
                                Discover House &rarr;
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ================================================================
         Newsletter Section
    ================================================================ --}}
    <section class="py-24 max-w-4xl mx-auto px-6 text-center">
        <div class="card-luxury p-12 md:p-16 relative overflow-hidden">
            {{-- Abstract glow --}}
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <div class="absolute -top-1/2 -left-1/2 w-full h-full rounded-full filter blur-[80px]" style="background: radial-gradient(circle, var(--color-gold-500) 0%, transparent 70%);"></div>
            </div>

            <div class="relative z-10 space-y-6">
                <span class="text-[0.6rem] tracking-[0.4em] uppercase text-[var(--color-gold-500)] font-semibold block">
                    Join the Inner Circle
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase">
                    VIP Membership
                </h2>
                <div class="divider-gold"></div>
                <p class="text-xs sm:text-sm text-[var(--color-obsidian-300)] leading-relaxed max-w-md mx-auto">
                    Subscribe to receive early access to limited collections, invitation-only boutique launches, and bespoke olfactory notes.
                </p>

                <form class="max-w-md mx-auto pt-4 flex flex-col sm:flex-row gap-3">
                    <input type="email"
                           placeholder="Enter your email address"
                           class="input-luxury text-center sm:text-left"
                           required>
                    <button type="submit" class="btn-gold shrink-0">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
