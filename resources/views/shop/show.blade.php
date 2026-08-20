<x-app-layout>
    <x-slot name="title">{{ $product->name }} — WeRush</x-slot>

    @php
        $defaultPrice = $product->sale_price ?? $product->base_price;
        $hasDiscount = !empty($product->sale_price);

        // Prep variant data for Alpine
        $variantsData = $product->variants->map(function ($v) use ($product) {
            $priceVal = $v->price ?? $product->sale_price ?? $product->base_price;
            return [
                'id'              => $v->id,
                'name'            => $v->name,
                'price'           => (float) $priceVal,
                'formatted'       => '₹' . number_format((float) $priceVal),
                'stock'           => $v->available_stock,
                'is_low_stock'    => $v->isLowStock(),
                'is_out_of_stock' => $v->isOutOfStock(),
                'sku'             => $v->sku,
            ];
        });
    @endphp

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12"
         x-data="{
            variants: {{ json_encode($variantsData) }},
            activeVariantId: {{ $product->variants->first()?->id ?? 'null' }},
            activeTab: 'notes',
            quantity: 1,
            selectedImage: '{{ $product->primary_image?->medium_url ?? $product->images->sortBy('sort_order')->first()?->medium_url ?? '' }}',
            showLightbox: false,
            lightboxImage: '',
            imageIndex: 0,
            galleryImages: @js($product->images->sortBy('sort_order')->map(fn($i) => ['medium' => $i->medium_url, 'large' => $i->large_url])->all()),
            get activeVariant() {
                return this.variants.find(v => v.id === this.activeVariantId) || null;
            },
            get priceDisplay() {
                return this.activeVariant ? this.activeVariant.formatted : '₹{{ number_format($defaultPrice) }}';
            },
            get stockDisplay() {
                if (!this.activeVariant || this.activeVariant.is_out_of_stock || this.activeVariant.stock <= 0) return 'Out of Stock';
                if (this.activeVariant.is_low_stock || this.activeVariant.stock <= 10) return 'Low Stock (Only ' + this.activeVariant.stock + ' left)';
                return 'In Stock';
            },
            incrementQty() {
                if (this.activeVariant && this.quantity < this.activeVariant.stock) {
                    this.quantity++;
                }
            },
            decrementQty() {
                if (this.quantity > 1) {
                    this.quantity--;
                }
            },
            openLightbox(src) {
                this.lightboxImage = src || this.selectedImage;
                this.showLightbox = true;
            },
            nextImage() {
                if (this.galleryImages.length === 0) return;
                this.imageIndex = (this.imageIndex + 1) % this.galleryImages.length;
                this.selectedImage = this.galleryImages[this.imageIndex].medium;
            },
            prevImage() {
                if (this.galleryImages.length === 0) return;
                this.imageIndex = (this.imageIndex - 1 + this.galleryImages.length) % this.galleryImages.length;
                this.selectedImage = this.galleryImages[this.imageIndex].medium;
            }
         }">

        {{-- Breadcrumb --}}
        <div class="flex items-center justify-between mb-6">
            <x-breadcrumbs :items="['Boutique Catalog' => route('shop.products.index'), $product->name => '']" />
            @if(($product->status->value ?? $product->status) !== 'active')
                <div class="px-3 py-1 bg-amber-500/20 text-amber-300 border border-amber-500/40 font-bold text-xs rounded uppercase">
                    Admin Preview Mode ({{ ucfirst($product->status->value ?? $product->status) }})
                </div>
            @endif
        </div>

        {{-- SEO Structured Product JSON-LD --}}
        @php
            $prodSchema = [
                "@context" => "https://schema.org",
                "@type" => "Product",
                "name" => $product->name,
                "image" => [
                    $product->primary_image?->medium_url ?? asset('placeholder.png')
                ],
                "description" => strip_tags($product->description),
                "sku" => $product->sku ?? $product->variants->first()?->sku ?? '',
                "brand" => [
                    "@type" => "Brand",
                    "name" => $product->brand->name ?? 'House Exclusive'
                ],
                "offers" => [
                    "@type" => "Offer",
                    "url" => url()->current(),
                    "priceCurrency" => "INR",
                    "price" => $product->effective_price,
                    "availability" => $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'
                ]
            ];
        @endphp
        <script type="application/ld+json">
            {!! json_encode($prodSchema, JSON_UNESCAPED_SLASHES) !!}
        </script>

        {{-- Main Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start mb-16">
            
            {{-- Gallery Panel --}}
            <div class="space-y-4">
                <div class="relative bg-[var(--color-obsidian-900)] aspect-[4/5] border border-[rgba(212,160,23,0.15)] overflow-hidden group">
                    <img :src="selectedImage"
                         alt="{{ $product->name }}"
                         @click="openLightbox(selectedImage)"
                         class="w-full h-full object-cover transition-transform duration-500 hover:scale-105 cursor-zoom-in">
                    
                    @if($hasDiscount)
                        <div class="absolute top-4 left-4 bg-[var(--color-gold-500)] text-black text-[0.65rem] font-bold tracking-widest uppercase px-3 py-1 rounded-[1px]">
                            Exclusive Sale
                        </div>
                    @endif

                    <!-- Prev/Next Overlay Buttons -->
                    @if($product->images->count() > 1)
                        <button @click.stop="prevImage()" class="absolute left-3 top-1/2 -translate-y-1/2 p-2 bg-black/60 text-amber-400 rounded-full hover:bg-black/80 transition opacity-0 group-hover:opacity-100">
                            ‹
                        </button>
                        <button @click.stop="nextImage()" class="absolute right-3 top-1/2 -translate-y-1/2 p-2 bg-black/60 text-amber-400 rounded-full hover:bg-black/80 transition opacity-0 group-hover:opacity-100">
                            ›
                        </button>
                    @endif
                </div>

                {{-- Thumbnails --}}
                @if($product->images->count() > 1)
                    <div class="flex gap-3 overflow-x-auto pb-2">
                        @foreach($product->images->sortBy('sort_order') as $idx => $img)
                            <button @click="selectedImage = '{{ $img->medium_url }}'; imageIndex = {{ $idx }}"
                                    :class="selectedImage === '{{ $img->medium_url }}' ? 'border-[var(--color-gold-500)]' : 'border-[rgba(212,160,23,0.1)]'"
                                    class="w-20 aspect-square bg-[var(--color-obsidian-900)] border hover:border-[var(--color-gold-400)] transition-colors overflow-hidden rounded-[1px] flex-shrink-0">
                                <img src="{{ $img->thumbnail_url }}" alt="Thumbnail" class="w-full h-full object-cover" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Lightbox Zoom Modal -->
            <div x-show="showLightbox" x-cloak @click.self="showLightbox = false" class="fixed inset-0 bg-black/90 z-50 flex items-center justify-center p-4">
                <div class="relative max-w-4xl w-full h-full max-h-[90vh] flex items-center justify-center">
                    <button @click="showLightbox = false" class="absolute top-4 right-4 text-amber-400 text-2xl font-bold p-2 hover:text-white">✕</button>
                    <img :src="lightboxImage" class="max-w-full max-h-full object-contain">
                </div>
            </div>

            {{-- Info Details Panel --}}
            <div class="space-y-6">
                <div>
                    <span class="text-xs tracking-[0.25em] uppercase text-[var(--color-gold-500)] font-bold">
                        {{ $product->brand->name ?? 'WeRush House' }}
                    </span>
                    <h1 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase mt-2">
                        {{ $product->name }}
                    </h1>
                    
                    {{-- Rating & Category --}}
                    <div class="flex items-center gap-3 mt-2 text-xs tracking-wide">
                        <div class="flex text-[var(--color-gold-500)]">
                            ★ <span class="text-[var(--color-obsidian-300)] ml-1">{{ $product->rating ?? '5.0' }}</span>
                        </div>
                        <span class="text-[var(--color-obsidian-500)]">|</span>
                        <span class="text-[var(--color-gold-600)] uppercase font-semibold text-[0.65rem] tracking-[0.15em]">
                            {{ $product->category->name }}
                        </span>
                    </div>
                </div>

                {{-- Pricing display (updates with active variant via Alpine) --}}
                <div class="bg-[var(--color-obsidian-800)] border border-[rgba(212,160,23,0.1)] p-5 rounded-[2px] flex items-center justify-between">
                    <div>
                        <p class="text-[0.55rem] tracking-[0.2em] uppercase text-[var(--color-obsidian-400)] mb-1">Price</p>
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl font-semibold text-[var(--color-gold-400)] font-display" x-text="priceDisplay"></span>
                            @if($hasDiscount)
                                <span class="text-xs text-[var(--color-obsidian-500)] line-through">₹{{ number_format($product->base_price) }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-[0.55rem] tracking-[0.2em] uppercase text-[var(--color-obsidian-400)] mb-1">Availability</p>
                        <span :class="activeVariant && activeVariant.stock > 0 ? 'text-green-500' : 'text-red-500'"
                              class="text-xs tracking-wider uppercase font-semibold"
                              x-text="stockDisplay"></span>
                    </div>
                </div>

                {{-- Short Description --}}
                <p class="text-xs text-[var(--color-obsidian-300)] font-light leading-relaxed tracking-wide">
                    {{ $product->short_description }}
                </p>

                {{-- Variant Selector --}}
                @if($product->variants->isNotEmpty())
                    <div>
                        <span class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-2.5">
                            Select Variant / Volume
                        </span>
                        <div class="flex flex-wrap gap-2.5">
                            <template x-for="v in variants" :key="v.id">
                                <button type="button"
                                        @click="activeVariantId = v.id; quantity = 1"
                                        :class="activeVariantId === v.id ? 'border-[var(--color-gold-400)] bg-[rgba(212,160,23,0.06)] text-[var(--color-gold-400)]' : 'border-[rgba(212,160,23,0.15)] text-[var(--color-obsidian-300)]'"
                                        class="px-4 py-2 text-xs tracking-widest font-medium uppercase border hover:border-[var(--color-gold-500)] transition-all duration-300 rounded-[2px]"
                                        :disabled="v.stock === 0">
                                    <span x-text="v.name"></span>
                                    <template x-if="v.stock === 0">
                                        <span class="text-[0.55rem] text-red-500 ml-1">(OOS)</span>
                                    </template>
                                </button>
                            </template>
                        </div>
                    </div>
                @endif

                {{-- Qty Selector --}}
                <div x-show="activeVariant && activeVariant.stock > 0">
                    <span class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-2.5">
                        Quantity
                    </span>
                    <div class="flex items-center border border-[rgba(212,160,23,0.2)] w-28 rounded-[2px] bg-[var(--color-obsidian-900)] overflow-hidden">
                        <button type="button" @click="decrementQty()" class="w-9 h-9 text-xs text-[var(--color-obsidian-300)] hover:text-white transition-colors">-</button>
                        <span class="flex-1 text-center text-xs text-[var(--color-obsidian-100)]" x-text="quantity"></span>
                        <button type="button" @click="incrementQty()" class="w-9 h-9 text-xs text-[var(--color-obsidian-300)] hover:text-white transition-colors">+</button>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="pt-4 flex flex-col sm:flex-row gap-3">
                    @auth
                        <template x-if="activeVariant && activeVariant.stock > 0">
                            <div class="flex-1 flex flex-col sm:flex-row gap-3">
                                {{-- Add to Cart --}}
                                <button type="button"
                                        @click="addToCart(activeVariantId, quantity)"
                                        class="btn-gold flex-1 text-center justify-center font-semibold">
                                    Add to Bag
                                </button>

                                {{-- Buy Now --}}
                                <a :href="'{{ route('shop.checkout') }}?variant_id=' + activeVariantId + '&quantity=' + quantity"
                                   class="btn-ghost !border-[var(--color-gold-500)] text-[var(--color-gold-400)] hover:bg-[var(--color-gold-500)] hover:text-black flex-1 text-center justify-center items-center flex font-semibold">
                                    Buy Now
                                </a>
                            </div>
                        </template>

                        {{-- Out of Stock Button --}}
                        <template x-if="!activeVariant || activeVariant.stock === 0">
                            <button type="button" disabled class="btn-ghost flex-1 opacity-50 cursor-not-allowed text-center justify-center font-semibold uppercase">
                                Sold Out
                            </button>
                        </template>

                        {{-- Wishlist action --}}
                        <form method="POST" action="{{ route('shop.wishlist.store') }}" class="sm:w-auto">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn-ghost w-full !px-5 !py-3 flex items-center justify-center gap-2">
                                <svg class="w-4.5 h-4.5 text-[var(--color-gold-500)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                </svg>
                                <span class="sm:hidden text-xs uppercase tracking-wider">Save to Wishlist</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-gold flex-1 text-center justify-center font-semibold">
                            Sign In to Purchase
                        </a>
                    @endauth
                </div>

                {{-- Share Buttons Block --}}
                <div class="pt-6 border-t border-[rgba(212,160,23,0.08)] space-y-3">
                    <span class="text-[0.6rem] tracking-[0.25em] uppercase text-[var(--color-obsidian-400)] block font-semibold">Share Masterpiece</span>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($product->name . ' — ' . url()->current()) }}" 
                           target="_blank" 
                           class="p-2.5 bg-[var(--color-obsidian-900)] border border-[rgba(212,160,23,0.1)] hover:border-[var(--color-gold-500)] text-zinc-400 hover:text-white transition-colors"
                           title="Share on WhatsApp">
                            <span class="text-[0.65rem] tracking-wider uppercase px-2 font-medium">WhatsApp</span>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                           target="_blank" 
                           class="p-2.5 bg-[var(--color-obsidian-900)] border border-[rgba(212,160,23,0.1)] hover:border-[var(--color-gold-500)] text-zinc-400 hover:text-white transition-colors"
                           title="Share on Facebook">
                            <span class="text-[0.65rem] tracking-wider uppercase px-2 font-medium">Facebook</span>
                        </a>
                        <a href="https://x.com/intent/tweet?text={{ urlencode($product->name) }}&url={{ urlencode(url()->current()) }}" 
                           target="_blank" 
                           class="p-2.5 bg-[var(--color-obsidian-900)] border border-[rgba(212,160,23,0.1)] hover:border-[var(--color-gold-500)] text-zinc-400 hover:text-white transition-colors"
                           title="Share on X">
                            <span class="text-[0.65rem] tracking-wider uppercase px-2 font-medium">X</span>
                        </a>
                        <a href="mailto:?subject={{ rawurlencode($product->name) }}&body={{ rawurlencode('Discover this rare fragrance: ' . url()->current()) }}" 
                           class="p-2.5 bg-[var(--color-obsidian-900)] border border-[rgba(212,160,23,0.1)] hover:border-[var(--color-gold-500)] text-zinc-400 hover:text-white transition-colors"
                           title="Share via Email">
                            <span class="text-[0.65rem] tracking-wider uppercase px-2 font-medium">Email</span>
                        </a>
                        <button type="button" 
                                @click="navigator.clipboard.writeText('{{ url()->current() }}'); $dispatch('toast', { message: 'Bespoke link copied to clipboard.', type: 'success' })"
                                class="p-2.5 bg-[var(--color-obsidian-900)] border border-[rgba(212,160,23,0.1)] hover:border-[var(--color-gold-500)] text-zinc-400 hover:text-white transition-colors cursor-pointer"
                                title="Copy link">
                            <span class="text-[0.65rem] tracking-wider uppercase px-2 font-medium">Copy Link</span>
                        </button>
                    </div>
                </div>

                {{-- Sticky Add to Cart Float panel --}}
                <div x-data="{ showSticky: false }"
                     x-init="window.addEventListener('scroll', () => { showSticky = window.scrollY > 500 })"
                     x-show="showSticky"
                     x-transition:enter="transition ease-out duration-300 transform"
                     x-transition:enter-start="translate-y-full opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition ease-in duration-200 transform"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="translate-y-full opacity-0"
                     class="fixed bottom-0 left-0 right-0 z-40 bg-[var(--color-obsidian-950)] border-t border-[var(--color-gold-900)] py-4 px-4 sm:px-6 shadow-2xl flex items-center justify-between gap-2 sm:gap-4 max-w-7xl mx-auto rounded-t-lg"
                     x-cloak>
                    <div class="flex items-center gap-2 sm:gap-4">
                        <img src="{{ $product->primary_image?->thumbnail_url ?? asset('placeholder.png') }}" class="w-10 h-12 object-cover bg-zinc-900 hidden sm:block">
                        <div>
                            <span class="text-[0.55rem] tracking-[0.2em] text-[var(--color-gold-600)] uppercase font-semibold block">{{ $product->brand->name ?? 'House Exclusive' }}</span>
                            <span class="text-xs uppercase font-light text-white tracking-wider truncate max-w-[120px] sm:max-w-[200px] block">{{ $product->name }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3">
                        <span class="text-xs text-[var(--color-gold-400)] font-semibold" x-text="priceDisplay"></span>
                        @auth
                            <template x-if="activeVariant && activeVariant.stock > 0">
                                <button type="button" 
                                        @click="addToCart(activeVariantId, quantity)" 
                                        class="btn-gold !py-2.5 !px-3 sm:!px-6 text-[0.65rem] font-semibold uppercase tracking-wider">
                                    Add to Bag
                                </button>
                            </template>
                            <template x-if="!activeVariant || activeVariant.stock === 0">
                                <button type="button" disabled class="btn-ghost !py-2.5 !px-3 sm:!px-6 opacity-50 cursor-not-allowed text-[0.65rem] uppercase tracking-wider font-semibold">
                                    Sold Out
                                </button>
                            </template>
                        @else
                            <a href="{{ route('login') }}" class="btn-gold !py-2.5 !px-3 sm:!px-6 text-[0.65rem] font-semibold uppercase tracking-wider">
                                Sign In
                            </a>
                        @endauth
                    </div>
                </div>

        {{-- Bottom Details Tab Container --}}
        <div class="mt-16 border-t border-[rgba(212,160,23,0.15)] pt-12">
            <div class="flex gap-8 mb-8 border-b border-[rgba(212,160,23,0.05)] pb-3 overflow-x-auto">
                <button @click="activeTab = 'notes'"
                        :class="activeTab === 'notes' ? 'text-[var(--color-gold-400)] border-b-2 border-[var(--color-gold-500)]' : 'text-[var(--color-obsidian-400)] hover:text-white'"
                        class="text-xs tracking-[0.2em] uppercase font-bold pb-2 transition-all">
                    Fragrance Profile
                </button>
                <button @click="activeTab = 'details'"
                        :class="activeTab === 'details' ? 'text-[var(--color-gold-400)] border-b-2 border-[var(--color-gold-500)]' : 'text-[var(--color-obsidian-400)] hover:text-white'"
                        class="text-xs tracking-[0.2em] uppercase font-bold pb-2 transition-all">
                    Bespoke Details
                </button>
                <button @click="activeTab = 'ingredients'"
                        :class="activeTab === 'ingredients' ? 'text-[var(--color-gold-400)] border-b-2 border-[var(--color-gold-500)]' : 'text-[var(--color-obsidian-400)] hover:text-white'"
                        class="text-xs tracking-[0.2em] uppercase font-bold pb-2 transition-all">
                    Ingredients
                </button>
                <button @click="activeTab = 'reviews'"
                        :class="activeTab === 'reviews' ? 'text-[var(--color-gold-400)] border-b-2 border-[var(--color-gold-500)]' : 'text-[var(--color-obsidian-400)] hover:text-white'"
                        class="text-xs tracking-[0.2em] uppercase font-bold pb-2 transition-all">
                    Customer Reviews ({{ $product->review_count }})
                </button>
            </div>

            {{-- Notes tab content --}}
            <div x-show="activeTab === 'notes'" class="space-y-4 animate-fade-in-up">
                <h3 class="font-display text-lg tracking-wider text-[var(--color-gold-400)] uppercase">Olfactory Composition</h3>
                <p class="text-xs text-[var(--color-obsidian-300)] leading-relaxed font-light max-w-2xl">
                    {{ $product->fragrance_notes ?? 'A symphony of rare botanical extracts, rich ambers, and hand-harvested spices.' }}
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-4 text-xs font-light tracking-wide max-w-4xl">
                    <div class="card-luxury p-5">
                        <span class="text-[0.6rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold block mb-1">Top Notes</span>
                        <p class="text-[var(--color-obsidian-200)]">Citrus, Bergamot, Pink Pepper</p>
                    </div>
                    <div class="card-luxury p-5">
                        <span class="text-[0.6rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold block mb-1">Heart Notes</span>
                        <p class="text-[var(--color-obsidian-200)]">Jasmine, Rose, Black Oud</p>
                    </div>
                    <div class="card-luxury p-5">
                        <span class="text-[0.6rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold block mb-1">Base Notes</span>
                        <p class="text-[var(--color-obsidian-200)]">Vetiver, Amber, Velvet Musk</p>
                    </div>
                </div>
            </div>

            {{-- Details tab content --}}
            <div x-show="activeTab === 'details'" class="space-y-4 animate-fade-in-up" x-cloak>
                <h3 class="font-display text-lg tracking-wider text-[var(--color-gold-400)] uppercase">Bespoke Specifications</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2 text-xs font-light max-w-2xl">
                    <div class="flex justify-between border-b border-[rgba(212,160,23,0.08)] pb-2.5">
                        <span class="text-[var(--color-obsidian-400)]">Gender Profile</span>
                        <span class="text-[var(--color-obsidian-200)] capitalize font-semibold">{{ $product->gender ?? 'Unisex' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-[rgba(212,160,23,0.08)] pb-2.5">
                        <span class="text(--color-obsidian-400)">Sillage & Longevity</span>
                        <span class="text-[var(--color-obsidian-200)] font-semibold">{{ $product->longevity ?? '8+ hours' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-[rgba(212,160,23,0.08)] pb-2.5">
                        <span class="text-[var(--color-obsidian-400)]">Concentration</span>
                        <span class="text-[var(--color-obsidian-200)] font-semibold">Eau de Parfum (EDP)</span>
                    </div>
                    <div class="flex justify-between border-b border-[rgba(212,160,23,0.08)] pb-2.5">
                        <span class="text-[var(--color-obsidian-400)]">SKU Ref</span>
                        <span class="text-[var(--color-obsidian-200)] font-semibold" x-text="activeVariant ? activeVariant.sku : '{{ $product->sku }}'"></span>
                    </div>
                </div>
                <div class="pt-4 max-w-2xl">
                    <h4 class="text-[0.65rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold mb-2">Description</h4>
                    <p class="text-xs text-[var(--color-obsidian-300)] leading-relaxed font-light">
                        {{ $product->description ?? 'Crafted by the master perfumers of WeRush, this scent is an elegant statement. Captured in a heavy gold-embossed glass bottle, it represents the absolute peak of fragrance design.' }}
                    </p>
                </div>
            </div>

            {{-- Ingredients tab content --}}
            <div x-show="activeTab === 'ingredients'" class="space-y-4 animate-fade-in-up" x-cloak>
                <h3 class="font-display text-lg tracking-wider text-[var(--color-gold-400)] uppercase">Ingredients List</h3>
                <p class="text-xs text-[var(--color-obsidian-300)] leading-relaxed font-light max-w-2xl">
                    {{ $product->ingredients ?? 'Alcohol Denat., Fragrance (Parfum), Water (Aqua), Linalool, Limonene, Citral, Geraniol, Coumarin, Benzyl Benzoate, Eugenol.' }}
                </p>
            </div>

            {{-- Reviews tab content --}}
            <div x-show="activeTab === 'reviews'" class="space-y-8 animate-fade-in-up" x-cloak x-data="{ showReviewModal: false, showReportModal: false, reportReviewId: null, rating: 5, comment: '' }">
                
                @php
                    $repo = app(\App\Domains\Reviews\Repositories\Contracts\ReviewRepositoryInterface::class);
                    $breakdown = $repo->getRatingBreakdown($product->id);
                    $approvedReviewsList = $product->approvedReviews()->with(['user', 'images', 'votes'])->latest()->get();
                @endphp

                <!-- Breakdown Summary Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 card-luxury p-6 border border-zinc-800">
                    <div class="text-center md:text-left flex flex-col justify-center border-b md:border-b-0 md:border-r border-zinc-800 pb-6 md:pb-0 md:pr-6">
                        <span class="text-4xl font-light text-[var(--color-gold-400)]">{{ number_format($breakdown['average'], 1) }}</span>
                        <div class="flex justify-center md:justify-start items-center text-amber-400 my-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= round($breakdown['average']) ? 'fill-current' : 'text-zinc-700' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <span class="text-xs text-zinc-400">Based on {{ $breakdown['total_count'] }} verified customer reviews</span>
                    </div>

                    <!-- Progress Bars -->
                    <div class="space-y-2 md:col-span-2">
                        @foreach ([5, 4, 3, 2, 1] as $star)
                            @php
                                $cnt = $breakdown['distribution'][$star] ?? 0;
                                $pct = $breakdown['total_count'] > 0 ? round(($cnt / $breakdown['total_count']) * 100) : 0;
                            @endphp
                            <div class="flex items-center text-xs text-zinc-400 gap-3">
                                <span class="w-12 text-right">{{ $star }} Stars</span>
                                <div class="flex-1 bg-zinc-900 h-2 rounded overflow-hidden border border-zinc-800">
                                    <div class="bg-[var(--color-gold-500)] h-full" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="w-10 text-right text-zinc-500">{{ $cnt }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Action & Write Modal -->
                <div class="flex justify-between items-center border-b border-zinc-800 pb-4">
                    <h3 class="text-sm font-light text-[var(--color-gold-400)] uppercase tracking-wider">Verified Buyer Reviews</h3>
                    @auth
                        <button type="button" @click="showReviewModal = true" class="btn-gold-sm text-xs px-4 py-2">
                            Write a Review
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="text-xs text-[var(--color-gold-400)] underline uppercase tracking-wider">
                            Sign in to review verified purchase
                        </a>
                    @endauth
                </div>

                <!-- Reviews List -->
                <div class="space-y-6">
                    @forelse ($approvedReviewsList as $rev)
                        <div class="card-luxury p-6 border border-zinc-800 space-y-3">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs font-semibold text-zinc-200">{{ $rev->user->name }}</span>
                                        @if ($rev->is_verified_purchase)
                                            <span class="px-2 py-0.5 text-[9px] uppercase tracking-wider rounded border border-emerald-500/40 bg-emerald-950/60 text-emerald-300">
                                                ✓ Verified Purchase
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex items-center text-amber-400 mt-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-3.5 h-3.5 {{ $i <= $rev->rating ? 'fill-current' : 'text-zinc-700' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                </div>
                                <span class="text-[10px] text-zinc-500">{{ $rev->created_at->format('M d, Y') }}</span>
                            </div>

                            <h4 class="text-xs font-medium text-zinc-100 uppercase tracking-wider">{{ $rev->title }}</h4>
                            <p class="text-xs text-zinc-300 leading-relaxed font-light">{{ $rev->comment }}</p>

                            @if ($rev->images->isNotEmpty())
                                <div class="flex gap-2 pt-1">
                                    @foreach ($rev->images as $img)
                                        <a href="{{ asset('storage/' . $img->image_path) }}" target="_blank" class="w-12 h-12 rounded border border-zinc-700 overflow-hidden block">
                                            <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Helpful Voting & Report Action -->
                            <div class="flex justify-between items-center pt-3 border-t border-zinc-800/80 text-[11px] text-zinc-400">
                                <div class="flex items-center space-x-4">
                                    <span>Was this helpful?</span>
                                    <form method="POST" action="{{ route('shop.reviews.vote', $rev->id) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="is_helpful" value="1">
                                        <button type="submit" class="hover:text-[var(--color-gold-400)] transition">
                                            👍 Helpful ({{ $rev->helpful_count }})
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('shop.reviews.vote', $rev->id) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="is_helpful" value="0">
                                        <button type="submit" class="hover:text-red-400 transition">
                                            👎 Unhelpful ({{ $rev->unhelpful_count }})
                                        </button>
                                    </form>
                                </div>

                                @auth
                                    @if (auth()->id() !== $rev->user_id)
                                        <button type="button" @click="showReportModal = true; reportReviewId = {{ $rev->id }}" class="hover:text-red-400 text-[10px] uppercase tracking-wider underline">
                                            Report
                                        </button>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    @empty
                        <div class="card-luxury p-8 text-center text-zinc-500 text-xs">
                            No approved customer reviews yet. Be the first verified buyer to share your olfactory impression!
                        </div>
                    @endforelse
                </div>

                <!-- Write Review Modal -->
                <div x-show="showReviewModal" class="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4" x-cloak>
                    <div class="card-luxury p-6 max-w-lg w-full space-y-4 border border-zinc-700">
                        <div class="flex justify-between items-center border-b border-zinc-800 pb-3">
                            <h3 class="text-sm font-light text-[var(--color-gold-400)] uppercase tracking-wider">Write Your Review</h3>
                            <button type="button" @click="showReviewModal = false" class="text-zinc-400 hover:text-white">&times;</button>
                        </div>
                        <form method="POST" action="{{ route('shop.reviews.store', $product->id) }}" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs uppercase text-zinc-400 mb-1">Star Rating *</label>
                                <select name="rating" x-model="rating" required class="w-full bg-zinc-900 border border-zinc-700 text-zinc-200 text-xs rounded p-2.5 focus:border-[var(--color-gold-500)]">
                                    <option value="5">★★★★★ Excellent (5 Stars)</option>
                                    <option value="4">★★★★☆ Very Good (4 Stars)</option>
                                    <option value="3">★★★☆☆ Average (3 Stars)</option>
                                    <option value="2">★★☆☆☆ Poor (2 Stars)</option>
                                    <option value="1">★☆☆☆☆ Terrible (1 Star)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs uppercase text-zinc-400 mb-1">Review Headline / Title *</label>
                                <input type="text" name="title" required placeholder="e.g., Exquisite sillage and regal projection" class="w-full bg-zinc-900 border border-zinc-700 text-zinc-200 text-xs rounded p-2.5 focus:border-[var(--color-gold-500)]">
                            </div>
                            <div>
                                <label class="block text-xs uppercase text-zinc-400 mb-1">Detailed Impression * (Min 20 characters)</label>
                                <textarea name="comment" x-model="comment" rows="4" minlength="20" maxlength="1500" required placeholder="Share your experience with longevity, notes, and occasion..." class="w-full bg-zinc-900 border border-zinc-700 text-zinc-200 text-xs rounded p-2.5 focus:border-[var(--color-gold-500)]"></textarea>
                                <span class="text-[10px] text-zinc-500 block text-right" x-text="comment.length + '/1500 characters'"></span>
                            </div>
                            <div>
                                <label class="block text-xs uppercase text-zinc-400 mb-1">Attach Photos (Optional, Max 5 images, 5MB each)</label>
                                <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="w-full bg-zinc-900 border border-zinc-700 text-zinc-400 text-xs rounded p-2">
                            </div>
                            <div class="flex justify-end space-x-2 pt-2 border-t border-zinc-800">
                                <button type="button" @click="showReviewModal = false" class="px-4 py-2 border border-zinc-700 text-zinc-400 text-xs rounded">Cancel</button>
                                <button type="submit" class="btn-gold-sm text-xs px-5 py-2">Submit for Review</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Report Review Modal -->
                <div x-show="showReportModal" class="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4" x-cloak>
                    <div class="card-luxury p-6 max-w-md w-full space-y-4 border border-zinc-700">
                        <div class="flex justify-between items-center border-b border-zinc-800 pb-3">
                            <h3 class="text-sm font-light text-[var(--color-gold-400)] uppercase tracking-wider">Report Review</h3>
                            <button type="button" @click="showReportModal = false" class="text-zinc-400 hover:text-white">&times;</button>
                        </div>
                        <form x-bind:action="'/reviews/' + reportReviewId + '/report'" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs uppercase text-zinc-400 mb-1">Reason *</label>
                                <select name="reason" required class="w-full bg-zinc-900 border border-zinc-700 text-zinc-200 text-xs rounded p-2.5 focus:border-[var(--color-gold-500)]">
                                    <option value="spam">Spam or Commercial</option>
                                    <option value="offensive">Offensive Language</option>
                                    <option value="fake">Fake Review</option>
                                    <option value="harassment">Harassment</option>
                                    <option value="other">Other Violation</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs uppercase text-zinc-400 mb-1">Details (Optional)</label>
                                <textarea name="details" rows="3" placeholder="Provide context for moderation concierge..." class="w-full bg-zinc-900 border border-zinc-700 text-zinc-200 text-xs rounded p-2 focus:border-[var(--color-gold-500)]"></textarea>
                            </div>
                            <div class="flex justify-end space-x-2 pt-2 border-t border-zinc-800">
                                <button type="button" @click="showReportModal = false" class="px-4 py-2 border border-zinc-700 text-zinc-400 text-xs rounded">Cancel</button>
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white text-xs font-bold rounded">Submit Report</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        {{-- Recommendations Sections --}}

        {{-- Related Products --}}
        @if(!$relatedProducts->isEmpty())
            <div class="mt-24 border-t border-[rgba(212,160,23,0.1)] pt-16">
                <div class="mb-12 text-center">
                    <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">Boutique Selection</span>
                    <h2 class="font-display text-2xl font-light tracking-widest text-white uppercase">Related Fragrances</h2>
                    <div class="divider-gold mt-3"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($relatedProducts as $p)
                        @include('shop.partials.product-card', ['product' => $p])
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Same Brand --}}
        @if(!$sameBrandProducts->isEmpty())
            <div class="mt-20 border-t border-[rgba(212,160,23,0.1)] pt-16">
                <div class="mb-12 text-center">
                    <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">Heritage House</span>
                    <h2 class="font-display text-2xl font-light tracking-widest text-white uppercase">More from {{ $product->brand->name ?? 'This Brand' }}</h2>
                    <div class="divider-gold mt-3"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($sameBrandProducts as $p)
                        @include('shop.partials.product-card', ['product' => $p])
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Same Category --}}
        @if(!$sameCategoryProducts->isEmpty())
            <div class="mt-20 border-t border-[rgba(212,160,23,0.1)] pt-16">
                <div class="mb-12 text-center">
                    <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">Fragrance Family</span>
                    <h2 class="font-display text-2xl font-light tracking-widest text-white uppercase">Similar to {{ $product->category->name ?? 'This Category' }}</h2>
                    <div class="divider-gold mt-3"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($sameCategoryProducts as $p)
                        @include('shop.partials.product-card', ['product' => $p])
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Recently Viewed --}}
        @if(!$recentlyViewed->isEmpty())
            <div class="mt-20 border-t border-[rgba(212,160,23,0.1)] pt-16">
                <div class="mb-12 text-center">
                    <span class="text-[0.55rem] tracking-[0.3em] uppercase text-[var(--color-gold-600)] font-semibold block mb-2">Your Footsteps</span>
                    <h2 class="font-display text-2xl font-light tracking-widest text-white uppercase">Recently Viewed</h2>
                    <div class="divider-gold mt-3"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($recentlyViewed as $p)
                        @include('shop.partials.product-card', ['product' => $p])
                    @endforeach
                </div>
            </div>
        @endif

    </div>

    @push('scripts')
    <script>
        function addToCart(variantId, qty) {
            fetch("{{ route('shop.cart.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    product_variant_id: variantId,
                    quantity: qty
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.message) {
                    // Update cart drawer
                    window.dispatchEvent(new CustomEvent('cart-updated'));
                    // Dispatch notification toast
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
