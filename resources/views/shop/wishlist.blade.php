<x-app-layout>
    <x-slot name="title">My Saved Collection — WeRush</x-slot>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
        <div class="mb-12 border-b border-[rgba(212,160,23,0.15)] pb-6">
            <span class="text-[0.6rem] tracking-[0.3em] uppercase text-[var(--color-gold-500)] font-semibold block">
                Bespoke Curation
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase mt-1">
                My Saved Collection
            </h1>
            <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
                Fragrances you have selected for your private catalog.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($wishlistItems as $item)
                @php
                    $product = $item->product;
                    $mainImage = $product->primary_image?->thumbnail_url ?? asset('placeholder.png');
                    $hasDiscount = !empty($product->sale_price);
                    $price = $product->sale_price ?? $product->base_price;
                @endphp
                <div class="card-luxury p-6 flex gap-5 relative overflow-hidden group">
                    {{-- Image --}}
                    <div class="w-24 aspect-[3/4] bg-[var(--color-obsidian-900)] overflow-hidden border border-[rgba(212,160,23,0.1)] flex-shrink-0">
                        <img src="{{ $mainImage }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>

                    {{-- Meta Details --}}
                    <div class="flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[0.55rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold">
                                {{ $product->brand->name ?? 'WeRush House' }}
                            </span>
                            <h3 class="font-display text-sm tracking-wider text-[var(--color-obsidian-100)] uppercase truncate mt-1">
                                <a href="{{ route('shop.products.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>
                            <div class="flex items-baseline gap-2 mt-2">
                                @if($hasDiscount)
                                    <span class="text-xs text-[var(--color-gold-400)] font-semibold">₹{{ number_format($product->sale_price) }}</span>
                                    <span class="text-[0.65rem] text-[var(--color-obsidian-500)] line-through">₹{{ number_format($product->base_price) }}</span>
                                @else
                                    <span class="text-xs text-[var(--color-gold-400)] font-semibold">₹{{ number_format($product->base_price) }}</span>
                                @endif
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="pt-3 border-t border-[rgba(212,160,23,0.05)] mt-3 flex items-center gap-3">
                            {{-- Add to Cart --}}
                            @if($product->stock > 0 && $product->variants->isNotEmpty())
                                <form method="POST" action="{{ route('shop.cart.store') }}" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="product_variant_id" value="{{ $product->variants->first()->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn-gold !py-1.5 w-full text-[0.6rem] !rounded-[1px] uppercase tracking-wider font-semibold">
                                        Add to Bag
                                    </button>
                                </form>
                            @else
                                <span class="text-[0.55rem] uppercase text-red-500 font-semibold flex-1">Out of Stock</span>
                            @endif

                            {{-- Remove --}}
                            <form method="POST" action="{{ route('shop.wishlist.destroy', $product->id) }}">
                                @csrf
                                <button type="submit" class="btn-ghost !py-1.5 !px-3 text-[0.6rem] !rounded-[1px] text-red-400 border-red-500/30 hover:border-red-500 hover:bg-red-950/20" title="Remove Item">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full border border-[rgba(212,160,23,0.1)] rounded-[2px] p-16 text-center">
                    <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide">No saved fragrances in your wishlist catalog.</p>
                    <a href="{{ route('shop.products.index') }}" class="btn-gold mt-6 inline-flex">
                        Explore Fragrances
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
