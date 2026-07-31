<x-app-layout>
    <x-slot name="title">Shop Catalogue — WeRush</x-slot>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12" x-data="{ showFilters: false }">

        {{-- Top Title / Banner --}}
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

        {{-- Top Actions Bar (Search and Sort) --}}
        <form method="GET" action="{{ route('shop.products.index') }}" id="filterForm" class="mb-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 bg-[var(--color-obsidian-800)] border border-[rgba(212,160,23,0.15)] p-5 rounded-[2px]">
                
                {{-- Search Bar --}}
                <div class="relative w-full md:max-w-md">
                    <input type="text"
                           name="search"
                           value="{{ $filters['search'] ?? '' }}"
                           placeholder="Search name, notes, ingredients..."
                           class="input-luxury !py-2.5 !pl-10 !text-xs font-light">
                    <div class="absolute left-3.5 top-3 text-[var(--color-gold-600)]">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                        </svg>
                    </div>
                </div>

                {{-- Filter Toggle & Sort selector --}}
                <div class="flex items-center justify-between md:justify-end gap-4 w-full md:w-auto">
                    <button type="button"
                            @click="showFilters = !showFilters"
                            class="btn-ghost !py-2.5 !px-5 text-xs flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75"/>
                        </svg>
                        <span x-text="showFilters ? 'Hide Filters' : 'Show Filters'">Filters</span>
                    </button>

                    <div class="relative min-w-[160px]">
                        <select name="sort_by"
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full bg-[var(--color-obsidian-900)] text-[var(--color-obsidian-200)] border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2.5 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)] transition-colors appearance-none cursor-pointer">
                            <option value="newest" {{ ($filters['sort_by'] ?? '') === 'newest' ? 'selected' : '' }}>Newest Arrival</option>
                            <option value="price_asc" {{ ($filters['sort_by'] ?? '') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ ($filters['sort_by'] ?? '') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="best_selling" {{ ($filters['sort_by'] ?? '') === 'best_selling' ? 'selected' : '' }}>Best Selling</option>
                        </select>
                        <div class="absolute right-3.5 top-3.5 text-[var(--color-gold-600)] pointer-events-none">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main Layout (Filters + Grid) --}}
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
                
                {{-- Sidebar Filters --}}
                <aside x-show="showFilters"
                       x-transition:enter="transition ease-out duration-300"
                       x-transition:enter-start="opacity-0 -translate-x-5"
                       x-transition:enter-end="opacity-100 translate-x-0"
                       x-transition:leave="transition ease-in duration-200"
                       x-transition:leave-start="opacity-100 translate-x-0"
                       x-transition:leave-end="opacity-0 -translate-x-5"
                       class="lg:col-span-1 space-y-6 bg-[var(--color-obsidian-800)] border border-[rgba(212,160,23,0.15)] p-6 rounded-[2px]">
                    
                    {{-- Categories --}}
                    <div>
                        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
                            Categories
                        </h4>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                                <input type="radio" name="category" value="" onchange="document.getElementById('filterForm').submit()"
                                       class="w-3.5 h-3.5 bg-transparent border-[rgba(212,160,23,0.3)] text-[var(--color-gold-500)] focus:ring-0 mr-2.5"
                                       {{ empty($filters['category']) ? 'checked' : '' }}>
                                All Categories
                            </label>
                            @foreach($categories as $category)
                                <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                                    <input type="radio" name="category" value="{{ $category->slug }}" onchange="document.getElementById('filterForm').submit()"
                                           class="w-3.5 h-3.5 bg-transparent border-[rgba(212,160,23,0.3)] text-[var(--color-gold-500)] focus:ring-0 mr-2.5"
                                           {{ ($filters['category'] ?? '') === $category->slug ? 'checked' : '' }}>
                                    {{ $category->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Brands --}}
                    <div>
                        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
                            Brands
                        </h4>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                                <input type="radio" name="brand" value="" onchange="document.getElementById('filterForm').submit()"
                                       class="w-3.5 h-3.5 bg-transparent border-[rgba(212,160,23,0.3)] text-[var(--color-gold-500)] focus:ring-0 mr-2.5"
                                       {{ empty($filters['brand']) ? 'checked' : '' }}>
                                All Brands
                            </label>
                            @foreach($brands as $brand)
                                <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                                    <input type="radio" name="brand" value="{{ $brand->slug }}" onchange="document.getElementById('filterForm').submit()"
                                           class="w-3.5 h-3.5 bg-transparent border-[rgba(212,160,23,0.3)] text-[var(--color-gold-500)] focus:ring-0 mr-2.5"
                                           {{ ($filters['brand'] ?? '') === $brand->slug ? 'checked' : '' }}>
                                    {{ $brand->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Gender --}}
                    <div>
                        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
                            Gender
                        </h4>
                        <div class="space-y-2">
                            @foreach(['' => 'All', 'men' => 'Men', 'women' => 'Women', 'unisex' => 'Unisex'] as $val => $lbl)
                                <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                                    <input type="radio" name="gender" value="{{ $val }}" onchange="document.getElementById('filterForm').submit()"
                                           class="w-3.5 h-3.5 bg-transparent border-[rgba(212,160,23,0.3)] text-[var(--color-gold-500)] focus:ring-0 mr-2.5"
                                           {{ ($filters['gender'] ?? '') === $val ? 'checked' : '' }}>
                                    {{ $lbl }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Longevity --}}
                    <div>
                        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
                            Longevity
                        </h4>
                        <div class="space-y-2">
                            @foreach(['' => 'All', '4 hours' => '4 Hours', '8 hours' => '8 Hours', '12+ hours' => '12+ Hours'] as $val => $lbl)
                                <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                                    <input type="radio" name="longevity" value="{{ $val }}" onchange="document.getElementById('filterForm').submit()"
                                           class="w-3.5 h-3.5 bg-transparent border-[rgba(212,160,23,0.3)] text-[var(--color-gold-500)] focus:ring-0 mr-2.5"
                                           {{ ($filters['longevity'] ?? '') === $val ? 'checked' : '' }}>
                                    {{ $lbl }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Price range --}}
                    <div>
                        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
                            Price Range (₹)
                        </h4>
                        <div class="grid grid-cols-2 gap-2 mb-3">
                            <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" placeholder="Min"
                                   class="bg-[var(--color-obsidian-900)] text-[var(--color-obsidian-200)] border border-[rgba(212,160,23,0.2)] text-xs p-2 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)]">
                            <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" placeholder="Max"
                                   class="bg-[var(--color-obsidian-900)] text-[var(--color-obsidian-200)] border border-[rgba(212,160,23,0.2)] text-xs p-2 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)]">
                        </div>
                        <button type="submit" class="btn-gold !py-2 w-full text-[0.65rem]">
                            Apply Price
                        </button>
                    </div>

                    {{-- Clear Filters button --}}
                    <div class="pt-4 border-t border-[rgba(212,160,23,0.1)]">
                        <a href="{{ route('shop.products.index') }}" class="btn-ghost !py-2 w-full text-[0.65rem] text-center block">
                            Reset Filters
                        </a>
                    </div>
                </aside>

                {{-- Product Grid --}}
                <div :class="showFilters ? 'lg:col-span-3' : 'lg:col-span-4'" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
                    @forelse($products as $product)
                        @php
                            $mainImage = $product->primary_image?->thumbnail_url ?? asset('placeholder.png');
                            $hasDiscount = !empty($product->sale_price);
                        @endphp
                        <div class="card-luxury flex flex-col justify-between relative overflow-hidden group">
                            
                            {{-- Image block --}}
                            <div class="relative bg-[var(--color-obsidian-900)] aspect-[3/4] overflow-hidden">
                                @php
                                    $hoverImage = $product->images->sortBy('sort_order')->slice(1, 1)->first();
                                @endphp
                                @if($hoverImage)
                                    <img src="{{ $mainImage }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover transition-opacity duration-500 absolute inset-0 group-hover:opacity-0 z-10"
                                         {{ $loop->first ? '' : 'loading=lazy' }}>
                                    <img src="{{ $hoverImage->thumbnail_url }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 absolute inset-0"
                                         loading="lazy">
                                @else
                                    <img src="{{ $mainImage }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                         {{ $loop->first ? '' : 'loading=lazy' }}>
                                @endif

                                {{-- Badges --}}
                                @php
                                    $defaultVariant = $product->variants->first();
                                    $isOos = $defaultVariant ? $defaultVariant->isOutOfStock() : false;
                                    $isLow = $defaultVariant ? $defaultVariant->isLowStock() : false;
                                    $avail = $defaultVariant ? $defaultVariant->available_stock : 0;
                                @endphp

                                @if($isOos)
                                    <div class="absolute top-3 left-3 bg-red-950/90 text-red-400 text-[0.6rem] font-bold tracking-widest uppercase px-2 py-0.5 rounded-[1px] border border-red-500/40">
                                        Out of Stock
                                    </div>
                                @elseif($isLow)
                                    <div class="absolute top-3 left-3 bg-amber-950/90 text-amber-300 text-[0.6rem] font-bold tracking-widest uppercase px-2 py-0.5 rounded-[1px] border border-amber-500/40">
                                        Only {{ $avail }} Left
                                    </div>
                                @elseif($hasDiscount)
                                    <div class="absolute top-3 left-3 bg-[var(--color-gold-500)] text-black text-[0.6rem] font-bold tracking-widest uppercase px-2 py-0.5 rounded-[1px]">
                                        Sale
                                    </div>
                                @endif

                                {{-- Quick actions hover overlay --}}
                                <div class="absolute inset-0 bg-black/60 flex items-center justify-center gap-3.5 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    
                                    {{-- Details --}}
                                    <a href="{{ route('shop.products.show', $product->slug) }}"
                                       class="p-2.5 bg-[var(--color-obsidian-800)] border border-[var(--color-gold-500)] rounded-full text-[var(--color-gold-400)] hover:bg-[var(--color-gold-500)] hover:text-black transition-colors"
                                       title="View details">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                        </svg>
                                    </a>

                                    {{-- Wishlist toggle --}}
                                    @auth
                                        <form method="POST" action="{{ route('shop.wishlist.store') }}">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <button type="submit"
                                                    class="p-2.5 bg-[var(--color-obsidian-800)] border border-[var(--color-gold-500)] rounded-full text-[var(--color-gold-400)] hover:bg-[var(--color-gold-500)] hover:text-black transition-colors"
                                                    title="Add to wishlist">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}"
                                           class="p-2.5 bg-[var(--color-obsidian-800)] border border-[var(--color-gold-500)] rounded-full text-[var(--color-gold-400)] hover:bg-[var(--color-gold-500)] hover:text-black transition-colors"
                                           title="Login to wishlist">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                            </svg>
                                        </a>
                                    @endauth
                                </div>
                            </div>

                            {{-- Product meta --}}
                            <div class="p-4 bg-[var(--color-obsidian-800)] border-t border-[rgba(212,160,23,0.05)]">
                                <span class="text-[0.55rem] tracking-[0.25em] uppercase text-[var(--color-gold-600)] font-semibold">
                                    {{ $product->brand->name ?? 'WeRush' }}
                                </span>
                                <h3 class="font-display text-sm tracking-widest text-[var(--color-obsidian-100)] uppercase truncate mt-1">
                                    <a href="{{ route('shop.products.show', $product->slug) }}">{{ $product->name }}</a>
                                </h3>
                                
                                {{-- Rating --}}
                                <div class="flex items-center gap-1 mt-1 text-[var(--color-gold-500)] text-[0.65rem]">
                                    <span>★</span>
                                    <span class="text-[var(--color-obsidian-300)]">{{ $product->rating ?? '5.0' }}</span>
                                </div>

                                {{-- Price & Stock --}}
                                <div class="flex justify-between items-center mt-3">
                                    <div class="flex items-baseline gap-2">
                                        @if($hasDiscount)
                                            <span class="text-xs text-[var(--color-gold-400)] font-semibold">₹{{ number_format($product->sale_price) }}</span>
                                            <span class="text-[0.65rem] text-[var(--color-obsidian-400)] line-through">₹{{ number_format($product->base_price) }}</span>
                                        @else
                                            <span class="text-xs text-[var(--color-gold-400)] font-semibold">₹{{ number_format($product->base_price) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        @if($product->stock > 0)
                                            <span class="text-[0.55rem] tracking-wider text-green-500 uppercase font-semibold">In Stock</span>
                                        @else
                                            <span class="text-[0.55rem] tracking-wider text-red-500 uppercase font-semibold">Out of Stock</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Quick Add to Cart button (Uses default first variant) --}}
                                @if($product->stock > 0 && $product->variants->isNotEmpty())
                                    <div class="mt-3.5">
                                        @auth
                                            <button type="button"
                                                    onclick="quickAddToCart({{ $product->variants->first()->id }})"
                                                    class="btn-gold !py-2 w-full text-[0.6rem] !rounded-[1px]">
                                                Quick Add
                                            </button>
                                        @else
                                            <a href="{{ route('login') }}"
                                               class="btn-ghost !py-2 w-full text-[0.6rem] text-center block !rounded-[1px]">
                                                Sign In to Buy
                                            </a>
                                        @endauth
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full border border-[rgba(212,160,23,0.1)] rounded-[2px] p-12 text-center">
                            <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide">No fragrances matched your selection criteria. Try refining your filters.</p>
                        </div>
                    @endforelse
                </div>
            </div>
            
            {{-- Pagination links --}}
            <div class="mt-12">
                {{ $products->links('vendor.pagination.simple-luxury') }}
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
                    // Trigger dispatch for cart drawer update
                    window.dispatchEvent(new CustomEvent('cart-updated'));
                    // Dispatch notification banner
                    window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: data.message, type: 'success' } }));
                } else if (data.errors) {
                    window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: Object.values(data.errors)[0][0], type: 'error' } }));
                }
            })
            .catch(err => {
                console.error("Cart error", err);
            });
        }
    </script>
    @endpush
</x-app-layout>
