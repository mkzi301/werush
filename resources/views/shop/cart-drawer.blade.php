<div x-cloak
     x-show="cartOpen"
     class="fixed inset-0 z-50 overflow-hidden"
     aria-labelledby="slide-over-title"
     role="dialog"
     aria-modal="true"
     x-init="
        window.addEventListener('cart-updated', () => fetchCart());
        if ({{ auth()->check() ? 'true' : 'false' }}) {
            fetchCart();
        }
     ">
    {{-- Background backdrop with glass blur --}}
    <div x-show="cartOpen"
         x-transition:enter="ease-in-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="cartOpen = false"
         class="absolute inset-0 bg-black/60 backdrop-blur-xs transition-opacity"></div>

    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
        {{-- Drawer Sliding Container --}}
        <div x-show="cartOpen"
             x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="pointer-events-auto w-screen max-w-md">
            
            <div class="flex h-full flex-col overflow-y-scroll bg-[var(--color-obsidian-900)] border-l border-[rgba(212,160,23,0.15)] shadow-2xl">
                
                {{-- Drawer Header --}}
                <div class="px-6 py-6 border-b border-[rgba(212,160,23,0.1)] flex items-center justify-between">
                    <div>
                        <h2 class="font-display text-lg tracking-widest text-[var(--color-gold-400)] uppercase font-light">
                            Shopping Bag
                        </h2>
                        <p class="text-[0.6rem] text-[var(--color-obsidian-400)] tracking-widest uppercase mt-0.5"
                           x-text="cartCount + ' Fragrances selected'"></p>
                    </div>
                    <button @click="cartOpen = false" class="text-[var(--color-obsidian-400)] hover:text-white transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18 18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Drawer Items list --}}
                <div class="flex-1 overflow-y-auto px-6 py-4 space-y-4">
                    <template x-for="item in items" :key="item.id">
                        <div class="flex gap-4 p-4 bg-[var(--color-obsidian-800)] border border-[rgba(212,160,23,0.06)] rounded-[1px] relative overflow-hidden group">
                            
                            {{-- Product Image --}}
                            <div class="w-16 aspect-[3/4] bg-[var(--color-obsidian-900)] border border-[rgba(212,160,23,0.1)] overflow-hidden flex-shrink-0">
                                <img :src="item.image" :alt="item.product_name" class="w-full h-full object-cover">
                            </div>

                            {{-- Product Metadata --}}
                            <div class="flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <span class="text-[0.55rem] tracking-[0.2em] text-[var(--color-gold-600)] uppercase font-semibold block" x-text="item.brand_name"></span>
                                            <h3 class="font-display text-xs tracking-wider text-[var(--color-obsidian-100)] uppercase truncate max-w-[180px] mt-0.5" x-text="item.product_name"></h3>
                                        </div>
                                        <button @click="removeItem(item.variant_id)" class="text-[var(--color-obsidian-500)] hover:text-red-400 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m14.74 9-.34 9m-4.78 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="text-[0.6rem] text-[var(--color-gold-500)] font-semibold tracking-wider mt-0.5" x-text="item.variant_name"></p>
                                </div>

                                {{-- Quantity Selector & Price subtotal --}}
                                <div class="flex justify-between items-center mt-2.5">
                                    <div class="flex items-center border border-[rgba(212,160,23,0.15)] rounded-[2px] bg-[var(--color-obsidian-900)] overflow-hidden scale-90 origin-left">
                                        <button type="button" @click="updateQty(item.variant_id, item.quantity - 1)" class="px-2 py-0.5 text-xs text-[var(--color-obsidian-400)] hover:text-white transition-colors">-</button>
                                        <span class="px-2.5 text-xs text-[var(--color-obsidian-200)]" x-text="item.quantity"></span>
                                        <button type="button" @click="updateQty(item.variant_id, item.quantity + 1)" class="px-2 py-0.5 text-xs text-[var(--color-obsidian-400)] hover:text-white transition-colors">+</button>
                                    </div>
                                    <span class="text-xs text-[var(--color-gold-400)] font-semibold" x-text="'₹' + (item.price * item.quantity).toLocaleString()"></span>
                                </div>
                            </div>

                        </div>
                    </template>

                    {{-- Empty Cart state --}}
                    <div x-show="items.length === 0" class="flex flex-col items-center justify-center h-64 text-center">
                        <svg class="w-12 h-12 text-[var(--color-obsidian-500)] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                        </svg>
                        <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide">Your shopping bag is empty.</p>
                        <a href="{{ route('shop.products.index') }}" @click="cartOpen = false" class="btn-gold mt-6 text-[0.65rem]">Explore catalog</a>
                    </div>
                </div>

                {{-- Drawer Footer --}}
                <div x-show="items.length > 0" class="border-t border-[rgba(212,160,23,0.15)] bg-[var(--color-obsidian-850)] px-6 py-6 space-y-4">
                    <div class="space-y-2 text-xs font-light tracking-wide text-[var(--color-obsidian-300)]">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="text-[var(--color-obsidian-100)]" x-text="'₹' + totals.subtotal.toLocaleString()"></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Luxury Tax (18% GST)</span>
                            <span class="text-[var(--color-obsidian-100)]" x-text="'₹' + totals.tax.toLocaleString()"></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Bespoke Shipping</span>
                            <span class="text-[var(--color-obsidian-100)]" x-text="totals.shipping === 0 ? 'Complimentary' : '₹' + totals.shipping"></span>
                        </div>
                        <div class="flex justify-between border-t border-[rgba(212,160,23,0.1)] pt-2.5 text-sm font-semibold">
                            <span class="text-[var(--color-gold-400)]">Grand Total</span>
                            <span class="text-[var(--color-gold-400)]" x-text="'₹' + totals.grand_total.toLocaleString()"></span>
                        </div>
                    </div>

                    <div class="pt-3">
                        <a href="{{ route('shop.checkout') }}"
                           @click="cartOpen = false"
                           class="btn-gold w-full text-center block font-semibold text-xs py-3 uppercase tracking-[0.15em]">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
