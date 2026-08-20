<x-app-layout>
    <x-slot name="title">WeRush — Luxury Fragrance House</x-slot>

    {{-- ================================================================
         Hero Section (Optimized Eager Image Load & No Layout Shift)
    ================================================================ --}}
    <section class="relative min-h-[85vh] flex items-center justify-center overflow-hidden bg-black py-20 px-6">
        {{-- High-end background overlay --}}
        <div class="absolute inset-0 opacity-20 pointer-events-none">
            <div class="absolute -top-1/4 -left-1/4 w-[600px] h-[600px] rounded-full filter blur-[120px]" style="background: radial-gradient(circle, var(--color-gold-900) 0%, transparent 70%);"></div>
            <div class="absolute -bottom-1/4 -right-1/4 w-[600px] h-[600px] rounded-full filter blur-[120px]" style="background: radial-gradient(circle, var(--color-gold-900) 0%, transparent 70%);"></div>
        </div>

        <div class="absolute inset-8 border border-[rgba(212,160,23,0.08)] pointer-events-none hidden lg:block">
            <div class="absolute top-0 left-8 right-8 h-px bg-gradient-to-r from-transparent via-[rgba(212,160,23,0.3)] to-transparent"></div>
            <div class="absolute bottom-0 left-8 right-8 h-px bg-gradient-to-r from-transparent via-[rgba(212,160,23,0.3)] to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto text-center animate-fade-in-up">
            <span class="text-[0.65rem] tracking-[0.4em] uppercase text-[var(--color-gold-500)] font-semibold mb-6 block">
                The Olfactory Masterpieces
            </span>

            <h1 class="font-display text-4xl sm:text-6xl lg:text-7xl font-light tracking-[0.12em] sm:tracking-[0.2em] text-gold-gradient uppercase leading-tight mb-8">
                Invisible Luxury
            </h1>

            <div class="divider-gold mb-8"></div>

            <p class="font-display text-lg sm:text-xl font-light italic max-w-xl mx-auto mb-12 text-[var(--color-obsidian-300)] leading-relaxed">
                "A fragrance announces your arrival and delays your departure." Explore bespoke extraits and rare parfums.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('shop.products.index') }}" class="btn-gold w-full sm:w-auto">
                    Explore Boutique
                </a>
                <a href="#featured" class="btn-ghost w-full sm:w-auto">
                    Featured Fragrances
                </a>
            </div>
        </div>
    </section>

    {{-- ================================================================
         Featured Collections (Spotlight Scent)
    ================================================================ --}}
    <section id="featured" class="py-24 max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">
                Boutique Favorites
            </span>
            <h2 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase">
                Featured Perfumes
            </h2>
            <div class="divider-gold mt-4"></div>
        </div>

        @if ($featuredProducts->isEmpty())
            <x-empty-state title="No Featured Products" description="Check back later for curated fragrances." />
        @else
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-8">
                @foreach ($featuredProducts as $product)
                    @include('shop.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </section>

    {{-- ================================================================
         Best Sellers Section
    ================================================================ --}}
    <section class="py-24 bg-[var(--color-obsidian-900)] border-y border-[rgba(212,160,23,0.1)]">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">
                    Highly Coveted
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase">
                    Best Sellers
                </h2>
                <div class="divider-gold mt-4"></div>
            </div>

            @if ($bestSellers->isEmpty())
                <x-empty-state title="No Best Sellers" />
            @else
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-8">
                    @foreach ($bestSellers as $product)
                        @include('shop.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ================================================================
         Curated Fragrance Houses
    ================================================================ --}}
    <section class="py-24 max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">
                Bespoke Perfume Houses
            </span>
            <h2 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase">
                Featured Brands
            </h2>
            <div class="divider-gold mt-4"></div>
        </div>

        @if ($brands->isEmpty())
            <x-empty-state title="No Brands" />
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($brands->take(8) as $brand)
                    <a href="{{ route('shop.products.index') }}?brand={{ $brand->slug }}" class="card-luxury p-8 flex flex-col justify-between items-center text-center min-h-[160px] group hover:border-[var(--color-gold-500)] transition-all duration-300">
                        <h3 class="font-display text-lg tracking-[0.2em] text-white uppercase group-hover:text-[var(--color-gold-400)] transition-colors">
                            {{ $brand->name }}
                        </h3>
                        <p class="text-[0.65rem] text-[var(--color-obsidian-450)] mt-2 line-clamp-2 leading-relaxed">
                            {{ $brand->description }}
                        </p>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ================================================================
         Olfactory Heritage - Why WeRush
    ================================================================ --}}
    <section class="py-24 bg-[var(--color-obsidian-900)] border-y border-[rgba(212,160,23,0.1)]">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">
                    Craftsmanship
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-white uppercase">
                    Olfactory Heritage
                </h2>
                <div class="divider-gold mt-4"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center text-xs font-light">
                <div class="card-luxury p-8 space-y-4">
                    <span class="text-[var(--color-gold-500)] font-display text-lg uppercase tracking-wider block">Rare Ingredients</span>
                    <p class="text-[var(--color-obsidian-350)] leading-relaxed">
                        We source directly from historical fields in Grasse, Tuscany, and Madagascar, securing absolute extraits and rare resins.
                    </p>
                </div>
                <div class="card-luxury p-8 space-y-4">
                    <span class="text-[var(--color-gold-500)] font-display text-lg uppercase tracking-wider block">Bespoke Curation</span>
                    <p class="text-[var(--color-obsidian-350)] leading-relaxed">
                        Every fragrance decant and bottle is packaged under strict temp controls and sealed with gold leaf wax stamps.
                    </p>
                </div>
                <div class="card-luxury p-8 space-y-4">
                    <span class="text-[var(--color-gold-500)] font-display text-lg uppercase tracking-wider block">Complimentary Shipping</span>
                    <p class="text-[var(--color-obsidian-350)] leading-relaxed">
                        Every order receives priority, temperature-controlled direct courier delivery in silk-padded packaging boxes.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         Testimonials
    ================================================================ --}}
    <section class="py-24 max-w-5xl mx-auto px-6 lg:px-8 text-center">
        <div class="text-center mb-16">
            <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">
                Olfactory Reviews
            </span>
            <h2 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-white uppercase">
                Bespoke Testimonials
            </h2>
            <div class="divider-gold mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-left text-xs font-light">
            <div class="card-luxury p-8 space-y-4 relative">
                <span class="text-3xl text-[var(--color-gold-500)] opacity-20 absolute top-4 left-6">&ldquo;</span>
                <p class="text-[var(--color-obsidian-300)] italic leading-relaxed pt-4">
                    "Royal Oud is a masterpiece. The transition from spicy bergamot to deep, dark velvet wood longevity is unparalleled. Delivery was immaculate."
                </p>
                <div class="flex justify-between items-center text-[0.65rem] tracking-wider text-[var(--color-gold-500)] uppercase font-semibold">
                    <span>Lady Genevieve</span>
                    <span>Verified Buyer</span>
                </div>
            </div>
            <div class="card-luxury p-8 space-y-4 relative">
                <span class="text-3xl text-[var(--color-gold-500)] opacity-20 absolute top-4 left-6">&ldquo;</span>
                <p class="text-[var(--color-obsidian-300)] italic leading-relaxed pt-4">
                    "Finding a signature scent that lingers for over 12 hours is rare. Maison Noir's extraction process leaves an invisible luxurious trail."
                </p>
                <div class="flex justify-between items-center text-[0.65rem] tracking-wider text-[var(--color-gold-500)] uppercase font-semibold">
                    <span>Lord Harrington</span>
                    <span>Verified Buyer</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         Recently Viewed Products (Session Only)
    ================================================================ --}}
    @if(!$recentlyViewed->isEmpty())
        <section class="py-24 bg-[var(--color-obsidian-900)] border-t border-[rgba(212,160,23,0.1)]">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">
                        Olfactory Footsteps
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-white uppercase">
                        Recently Viewed
                    </h2>
                    <div class="divider-gold mt-4"></div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-8">
                    @foreach($recentlyViewed as $product)
                        @include('shop.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================================================================
         VIP Membership Newsletter Section
    ================================================================ --}}
    <section class="py-24 max-w-4xl mx-auto px-6 text-center">
        <div class="card-luxury p-12 md:p-16 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <div class="absolute -top-1/2 -left-1/2 w-full h-full rounded-full filter blur-[80px]" style="background: radial-gradient(circle, var(--color-gold-500) 0%, transparent 70%);"></div>
            </div>

            <div class="relative z-10 space-y-6">
                <span class="text-[0.6rem] tracking-[0.4em] uppercase text-[var(--color-gold-500)] font-semibold block">
                    Join the Inner Circle
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase">
                    VIP Olfactory Club
                </h2>
                <div class="divider-gold"></div>
                <p class="text-xs sm:text-sm text-[var(--color-obsidian-300)] leading-relaxed max-w-md mx-auto">
                    Subscribe to receive early notification of Grasse private releases, boutique events, and members-only allocations.
                </p>

                <form @submit.prevent="$dispatch('toast', { message: 'Bespoke subscription successful.', type: 'success' })" class="max-w-md mx-auto pt-4 flex flex-col sm:flex-row gap-3">
                    <input type="email"
                           placeholder="Enter your email address"
                           class="input-luxury text-center sm:text-left flex-1"
                           required>
                    <button type="submit" class="btn-gold shrink-0">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
