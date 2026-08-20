@php
    if (! function_exists('highlightMatch')) {
        function highlightMatch($text, $search) {
            if (empty($search)) return e($text);
            // Highlight matching terms case-insensitively
            return preg_replace('/(' . preg_quote($search, '/') . ')/ri', '<mark class="bg-[rgba(212,160,23,0.3)] text-[var(--color-gold-400)] px-0.5 font-normal">$1</mark>', e($text));
        }
    }
@endphp

<x-app-layout>
    <x-slot name="title">Shop Catalogue — WeRush</x-slot>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12"
         x-data="{
             showFilters: false,
             mobileFiltersOpen: false,
             searchQuery: '{{ $filters['search'] ?? '' }}',
             suggestions: [],
             recentSearches: [],
             popularSearches: [],
             loadingSuggestions: false,
             showSuggestions: false,
             fetchSuggestions() {
                 if (this.searchQuery.length < 2) {
                     this.suggestions = [];
                     return;
                 }
                 this.loadingSuggestions = true;
                 fetch('/search/autocomplete?query=' + encodeURIComponent(this.searchQuery))
                     .then(res => res.json())
                     .then(data => {
                         this.suggestions = data.products;
                         this.recentSearches = data.recent;
                         this.popularSearches = data.popular;
                         this.loadingSuggestions = false;
                     });
             }
         }"
         x-init="
             fetch('/search/autocomplete')
                 .then(res => res.json())
                 .then(data => {
                     this.recentSearches = data.recent;
                     this.popularSearches = data.popular;
                 });
         ">

        {{-- Dynamic Breadcrumbs --}}
        <x-breadcrumbs :items="['Boutique Catalog' => route('shop.products.index')]" />

        {{-- Top Header Section --}}
        <div class="text-center mb-16">
            <span class="text-[0.65rem] tracking-[0.3em] uppercase text-[var(--color-gold-500)] font-semibold">
                Explore the Vault
            </span>
            <h1 class="font-display text-4xl sm:text-5xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase mt-2">
                Luxury Perfume Collection
            </h1>
            <p class="max-w-xl mx-auto text-xs text-[var(--color-obsidian-400)] tracking-wide mt-4 font-light leading-relaxed">
                Indulge in bespoke olfactory experiences handcrafted for the discerning individual.
            </p>
        </div>

        {{-- Filters & Catalog Form --}}
        <form method="GET" action="{{ route('shop.products.index') }}" id="filterForm" class="mb-10">
            
            {{-- Search & Sort Action Bar --}}
            <div class="flex flex-col lg:flex-row justify-between items-center gap-4 bg-[var(--color-obsidian-800)] border border-[rgba(212,160,23,0.15)] p-5 rounded-[2px] mb-8">
                
                {{-- Live Search Autocomplete Input --}}
                <div class="relative w-full lg:max-w-md" @click.away="showSuggestions = false">
                    <input type="text"
                           name="search"
                           x-model="searchQuery"
                           @input.debounce.300ms="fetchSuggestions()"
                           @focus="showSuggestions = true; fetchSuggestions()"
                           placeholder="Search by name, brand, SKU, notes..."
                           class="input-luxury !py-2.5 !pl-10 !text-xs font-light w-full"
                           aria-label="Search Boutique catalog">
                    <div class="absolute left-3.5 top-3 text-[var(--color-gold-600)]">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                        </svg>
                    </div>

                    {{-- Autocomplete Dropdown --}}
                    <div x-show="showSuggestions && (suggestions.length > 0 || recentSearches.length > 0 || popularSearches.length > 0)"
                         class="absolute left-0 right-0 mt-2 bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] shadow-2xl z-[90] p-4 text-xs space-y-4"
                         x-cloak>
                        
                        {{-- Recent Queries --}}
                        <div x-show="recentSearches.length > 0">
                            <span class="text-[0.55rem] tracking-wider text-[var(--color-gold-600)] uppercase font-semibold block mb-2">Recent Searches</span>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="item in recentSearches">
                                    <button type="button" 
                                            @click="searchQuery = item; $nextTick(() => document.getElementById('filterForm').submit())"
                                            class="px-2.5 py-1 bg-[var(--color-obsidian-900)] border border-zinc-800/40 text-zinc-300 hover:border-[var(--color-gold-500)] transition-colors rounded-[2px]"
                                            x-text="item"></button>
                                </template>
                            </div>
                        </div>

                        {{-- Trending Terms --}}
                        <div>
                            <span class="text-[0.55rem] tracking-wider text-[var(--color-gold-600)] uppercase font-semibold block mb-2">Popular Fragrance Searches</span>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="item in popularSearches">
                                    <button type="button"
                                            @click="searchQuery = item; $nextTick(() => document.getElementById('filterForm').submit())"
                                            class="px-2.5 py-1 bg-[var(--color-obsidian-900)] border border-zinc-800/40 text-zinc-300 hover:border-[var(--color-gold-500)] transition-colors rounded-[2px]"
                                            x-text="item"></button>
                                </template>
                            </div>
                        </div>

                        {{-- Matching Products --}}
                        <div x-show="suggestions.length > 0" class="border-t border-zinc-900 pt-3">
                            <span class="text-[0.55rem] tracking-wider text-[var(--color-gold-600)] uppercase font-semibold block mb-2">Matching Products</span>
                            <div class="space-y-3">
                                <template x-for="prod in suggestions" :key="prod.slug">
                                    <a :href="'/product/' + prod.slug" class="flex items-center gap-3 hover:bg-[var(--color-obsidian-900)] p-2 transition-colors border border-transparent hover:border-zinc-800/60">
                                        <img :src="prod.image" class="w-8 h-10 object-cover bg-zinc-900" alt="">
                                        <div class="flex-1 min-w-0">
                                            <span class="text-[0.6rem] text-[var(--color-gold-500)] uppercase font-semibold" x-text="prod.brand"></span>
                                            <p class="text-white font-medium truncate" x-text="prod.name"></p>
                                        </div>
                                        <span class="text-[var(--color-gold-400)] font-semibold" x-text="'₹' + prod.price"></span>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Mobile Filters Toggle & Desktop Sorter --}}
                <div class="flex items-center justify-between lg:justify-end gap-4 w-full lg:w-auto">
                    {{-- Desktop filter trigger --}}
                    <button type="button"
                            @click="showFilters = !showFilters"
                            class="hidden lg:flex btn-ghost !py-2.5 !px-5 text-xs items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75"/>
                        </svg>
                        <span x-text="showFilters ? 'Hide Filters' : 'Show Filters'">Filters</span>
                    </button>

                    {{-- Mobile filter trigger --}}
                    <button type="button"
                            @click="mobileFiltersOpen = true"
                            class="lg:hidden btn-ghost !py-2.5 !px-5 text-xs flex items-center gap-2 w-full sm:w-auto justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75"/>
                        </svg>
                        <span>Filter Boutique</span>
                    </button>

                    <div class="relative min-w-[200px] w-full sm:w-auto">
                        <select name="sort_by"
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full bg-[var(--color-obsidian-900)] text-[var(--color-obsidian-200)] border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2.5 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)] transition-colors appearance-none cursor-pointer"
                                aria-label="Sort products by">
                            <option value="newest" {{ ($filters['sort_by'] ?? '') === 'newest' ? 'selected' : '' }}>Newest Arrival</option>
                            <option value="oldest" {{ ($filters['sort_by'] ?? '') === 'oldest' ? 'selected' : '' }}>Oldest Heritage</option>
                            <option value="price_asc" {{ ($filters['sort_by'] ?? '') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ ($filters['sort_by'] ?? '') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="best_selling" {{ ($filters['sort_by'] ?? '') === 'best_selling' ? 'selected' : '' }}>Best Selling</option>
                            <option value="most_popular" {{ ($filters['sort_by'] ?? '') === 'most_popular' ? 'selected' : '' }}>Most Popular</option>
                            <option value="featured" {{ ($filters['sort_by'] ?? '') === 'featured' ? 'selected' : '' }}>Featured Spotlight</option>
                            <option value="alphabetical" {{ ($filters['sort_by'] ?? '') === 'alphabetical' ? 'selected' : '' }}>Alphabetical (A-Z)</option>
                        </select>
                        <div class="absolute right-3.5 top-3.5 text-[var(--color-gold-600)] pointer-events-none">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Catalog Layout Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
                
                {{-- Desktop Filter Sidebar (Dynamic toggle) --}}
                <aside x-show="showFilters"
                       x-transition:enter="transition ease-out duration-300"
                       x-transition:enter-start="opacity-0 -translate-x-5"
                       x-transition:enter-end="opacity-100 translate-x-0"
                       x-transition:leave="transition ease-in duration-200"
                       x-transition:leave-start="opacity-100 translate-x-0"
                       x-transition:leave-end="opacity-0 -translate-x-5"
                       class="hidden lg:block lg:col-span-1 space-y-6 bg-[var(--color-obsidian-800)] border border-[rgba(212,160,23,0.15)] p-6 rounded-[2px]"
                       x-cloak>
                    @include('shop.partials.filters-checklist')
                </aside>

                {{-- Product Catalog Listing grid --}}
                <div :class="showFilters ? 'lg:col-span-3' : 'lg:col-span-4'" class="transition-all duration-300">
                    @if($products->isEmpty())
                        <x-empty-state title="No Fragrances Found"
                                       description="We couldn't find any products matching your specific selection filter set."
                                       actionUrl="{{ route('shop.products.index') }}"
                                       actionLabel="Reset Active Filters" />
                    @else
                        <div class="grid" 
                             :class="showFilters ? 'grid-cols-2 md:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-6' : 'grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6'">
                            @foreach($products as $product)
                                @include('shop.partials.product-card', ['product' => $product])
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-12">
                            {{ $products->links() }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- ================================================================
                 Mobile Slide-over Filter Drawer (Optimized Touch Targets)
            ================================================================ --}}
            <div x-show="mobileFiltersOpen"
                 class="fixed inset-0 z-50 overflow-hidden lg:hidden"
                 x-cloak
                 role="dialog"
                 aria-modal="true">
                <div class="absolute inset-0 overflow-hidden">
                    {{-- Overlay background --}}
                    <div x-show="mobileFiltersOpen"
                         x-transition:enter="ease-in-out duration-300"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="ease-in-out duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         @click="mobileFiltersOpen = false"
                         class="absolute inset-0 bg-black/70 backdrop-blur-sm transition-opacity"></div>

                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                        <div x-show="mobileFiltersOpen"
                             x-transition:enter="transform transition ease-in-out duration-300 sm:duration-300"
                             x-transition:enter-start="translate-x-full"
                             x-transition:enter-end="translate-x-0"
                             x-transition:leave="transform transition ease-in-out duration-300 sm:duration-300"
                             x-transition:leave-start="translate-x-0"
                             x-transition:leave-end="translate-x-full"
                             class="pointer-events-auto w-screen max-w-md bg-[var(--color-obsidian-950)] border-l border-[var(--color-gold-900)]">
                            
                            <div class="flex h-full flex-col overflow-y-scroll py-6 shadow-xl">
                                <div class="px-4 sm:px-6 flex items-center justify-between border-b border-zinc-800 pb-4 mb-4">
                                    <h2 class="text-sm font-semibold tracking-widest text-[var(--color-gold-400)] uppercase">FILTER BOUTIQUE</h2>
                                    <button type="button" @click="mobileFiltersOpen = false" class="text-zinc-400 hover:text-white">
                                        <span class="sr-only">Close drawer</span>
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18 18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>

                                <div class="relative flex-1 px-4 sm:px-6 space-y-6">
                                    @include('shop.partials.filters-checklist')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </form>

    </div>

    @push('scripts')
    <script>
        function quickAddToCart(variantId) {
            fetch("{{ route('shop.cart.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    product_variant_id: variantId,
                    quantity: 1
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.message) {
                    window.dispatchEvent(new CustomEvent('cart-updated'));
                    window.dispatchEvent(new CustomEvent('toast', { detail: { message: data.message, type: 'success' } }));
                } else if (data.errors) {
                    window.dispatchEvent(new CustomEvent('toast', { detail: { message: Object.values(data.errors)[0][0], type: 'error' } }));
                } else {
                    window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Distillation Error adding item to cart.', type: 'error' } }));
                }
            })
            .catch(() => {
                window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Connection Error adding item to cart.', type: 'error' } }));
            });
        }
    </script>
    @endpush
</x-app-layout>
