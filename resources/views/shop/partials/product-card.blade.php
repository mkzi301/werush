@php
    $mainImage = $product->primary_image?->thumbnail_url ?? asset('placeholder.png');
    $hasDiscount = ! empty($product->sale_price);
    $defaultVariant = $product->variants->first();
    $isOos = $product->stock <= 0;
    $isLow = $product->stock > 0 && $product->stock <= 5;
    $avail = $product->stock;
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
                 loading="lazy">
            <img src="{{ $hoverImage->thumbnail_url }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 absolute inset-0"
                 loading="lazy">
        @else
            <img src="{{ $mainImage }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                 loading="lazy">
        @endif

        {{-- Badges Stack --}}
        <div class="absolute top-3 left-3 flex flex-col gap-1.5 z-20">
            @if($isOos)
                <span class="bg-red-950/90 text-red-400 text-[0.55rem] font-bold tracking-widest uppercase px-2 py-0.5 rounded-[1px] border border-red-500/40">
                    Out of Stock
                </span>
            @endif
            @if($product->is_best_seller)
                <span class="bg-[rgba(212,160,23,0.9)] text-black text-[0.55rem] font-bold tracking-widest uppercase px-2 py-0.5 rounded-[1px]">
                    Best Seller
                </span>
            @endif
            @if($product->is_new_arrival)
                <span class="bg-blue-950/90 text-blue-400 text-[0.55rem] font-bold tracking-widest uppercase px-2 py-0.5 rounded-[1px] border border-blue-500/30">
                    New
                </span>
            @endif
            @if($hasDiscount && !$isOos)
                <span class="bg-emerald-950/90 text-emerald-400 text-[0.55rem] font-bold tracking-widest uppercase px-2 py-0.5 rounded-[1px] border border-emerald-500/30">
                    Sale
                </span>
            @endif
            @if($isLow && !$isOos)
                <span class="bg-amber-950/90 text-amber-300 text-[0.55rem] font-bold tracking-widest uppercase px-2 py-0.5 rounded-[1px] border border-amber-500/40">
                    Only {{ $avail }} Left
                </span>
            @endif
        </div>

        {{-- Wishlist Button (Always visible on mobile, visible on hover on desktop) --}}
        <div class="absolute top-3 right-3 z-20 md:opacity-0 md:group-hover:opacity-100 md:transition-opacity md:duration-300">
            @auth
                <form method="POST" action="{{ route('shop.wishlist.store') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit"
                            class="p-2 bg-[var(--color-obsidian-950)]/90 backdrop-blur-md border border-[rgba(212,160,23,0.3)] rounded-full text-[var(--color-gold-400)] hover:bg-[var(--color-gold-500)] hover:text-black transition-colors"
                            title="Add to wishlist">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                        </svg>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="p-2 bg-[var(--color-obsidian-950)]/90 backdrop-blur-md border border-[rgba(212,160,23,0.3)] rounded-full text-[var(--color-gold-400)] hover:bg-[var(--color-gold-500)] hover:text-black transition-colors"
                   title="Login to wishlist">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                </a>
            @endauth
        </div>

        {{-- Quick actions hover overlay --}}
        <div class="hidden md:flex absolute inset-0 bg-black/40 items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
            <a href="{{ route('shop.products.show', $product->slug) }}"
               class="px-4 py-2 bg-[var(--color-gold-500)] text-black text-xs font-semibold tracking-wider uppercase hover:bg-[var(--color-gold-400)] transition-colors rounded-[2px]"
               title="View details">
                View Masterpiece
            </a>
        </div>
    </div>

    {{-- Product meta --}}
    <div class="p-4 bg-[var(--color-obsidian-800)] border-t border-[rgba(212,160,23,0.05)]">
        <span class="text-[0.55rem] tracking-[0.25em] uppercase text-[var(--color-gold-600)] font-semibold">
            {{ $product->brand->name ?? 'House Exclusive' }}
        </span>
        <h3 class="font-display text-sm tracking-widest text-[var(--color-obsidian-100)] uppercase truncate mt-1">
            <a href="{{ route('shop.products.show', $product->slug) }}">{{ $product->name }}</a>
        </h3>
        
        {{-- Rating --}}
        <div class="flex items-center gap-1 mt-1 text-[var(--color-gold-500)] text-[0.65rem]">
            <span aria-hidden="true">★</span>
            <span class="text-[var(--color-obsidian-300)]" aria-label="Rated {{ $product->rating ?? '5.0' }} out of 5 stars">{{ $product->rating ?? '5.0' }}</span>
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
                            class="btn-gold !py-2 w-full text-[0.6rem] !rounded-[1px] font-semibold tracking-wider uppercase">
                        Quick Add
                    </button>
                @else
                    <a href="{{ route('login') }}"
                       class="btn-ghost !py-2 w-full text-[0.6rem] text-center block !rounded-[1px] font-semibold tracking-wider uppercase">
                        Sign In to Buy
                    </a>
                @endauth
            </div>
        @endif
    </div>
</div>
