<x-app-layout>
    <x-slot name="title">Luxury Checkout — WeRush</x-slot>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12" x-data="{ showAddressModal: false }">
        <div class="mb-12 border-b border-[rgba(212,160,23,0.15)] pb-6">
            <span class="text-[0.6rem] tracking-[0.3em] uppercase text-[var(--color-gold-500)] font-semibold block">
                Secure Order Gateway
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase mt-1">
                Luxury Checkout
            </h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            {{-- Left Side: Address Book and Payment Options (8 columns) --}}
            <div class="lg:col-span-8 space-y-8">
                
                {{-- Address Book Selection Section --}}
                <div class="card-luxury p-5 sm:p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-display text-lg tracking-wider text-[var(--color-gold-400)] uppercase">
                            1. Select Delivery Address
                        </h3>
                        <button type="button"
                                @click="showAddressModal = true"
                                class="btn-ghost !py-1.5 !px-3 text-[0.65rem] flex items-center gap-1.5">
                            + Add New Address
                        </button>
                    </div>

                    {{-- Form block containing all order params --}}
                    <form method="POST" action="{{ route('shop.checkout.place') }}" id="placeOrderForm" class="space-y-6">
                        @csrf

                        {{-- Hidden inputs for Buy Now flow --}}
                        @if(!empty($variantId) && !empty($quantity))
                            <input type="hidden" name="variant_id" value="{{ $variantId }}">
                            <input type="hidden" name="quantity" value="{{ $quantity }}">
                        @endif

                        {{-- Address radio cards --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @forelse($addresses as $addr)
                                <label class="relative border border-[rgba(212,160,23,0.15)] p-5 rounded-[2px] bg-[var(--color-obsidian-900)] cursor-pointer hover:border-[var(--color-gold-500)] transition-all flex items-start gap-3">
                                    <div class="flex items-center h-5 mt-0.5">
                                        <input type="radio"
                                               name="address_id"
                                               value="{{ $addr->id }}"
                                               required
                                               class="w-4 h-4 text-[var(--color-gold-500)] focus:ring-0"
                                               {{ $addr->is_default ? 'checked' : '' }}>
                                    </div>
                                    <div class="text-xs text-[var(--color-obsidian-300)] space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-[var(--color-gold-400)] uppercase tracking-wider text-[0.65rem] bg-[rgba(212,160,23,0.06)] px-2 py-0.5" x-text="'{{ $addr->label }}'"></span>
                                            @if($addr->is_default)
                                                <span class="text-[0.55rem] text-green-500 uppercase tracking-widest font-semibold">(Default)</span>
                                            @endif
                                        </div>
                                        <p class="font-semibold text-white mt-1">{{ $addr->recipient_name }}</p>
                                        <p>{{ $addr->line1 }}</p>
                                        @if($addr->line2)
                                            <p>{{ $addr->line2 }}</p>
                                        @endif
                                        <p>{{ $addr->city }}, {{ $addr->state }} - {{ $addr->postal_code }}</p>
                                        <p class="text-[var(--color-obsidian-400)]">Tel: {{ $addr->phone }}</p>
                                    </div>
                                </label>
                            @empty
                                <div class="col-span-full border border-dashed border-[rgba(212,160,23,0.15)] p-8 text-center rounded-[2px]">
                                    <p class="text-xs text-[var(--color-obsidian-400)]">No saved delivery addresses found. Please add a new shipping address.</p>
                                </div>
                            @endforelse
                        </div>
                        <x-input-error :messages="$errors->get('address_id')" class="mt-1" />

                        {{-- Payment Method Selection --}}
                        <div class="pt-6 border-t border-[rgba(212,160,23,0.1)]">
                            <h3 class="font-display text-lg tracking-wider text-[var(--color-gold-400)] uppercase mb-5">
                                2. Select Payment Method
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <label class="border border-[rgba(212,160,23,0.15)] p-5 rounded-[2px] bg-[var(--color-obsidian-900)] cursor-pointer hover:border-[var(--color-gold-500)] transition-all flex items-start gap-3">
                                    <div class="flex items-center h-5 mt-0.5">
                                        <input type="radio"
                                               name="payment_method"
                                               value="cod"
                                               required
                                               class="w-4 h-4 text-[var(--color-gold-500)] focus:ring-0"
                                               checked>
                                    </div>
                                    <div class="text-xs">
                                        <p class="font-semibold text-white">Cash on Delivery (COD)</p>
                                        <p class="text-[var(--color-obsidian-400)] font-light mt-1">Pay with cash upon delivery of your luxury parcel.</p>
                                    </div>
                                </label>

                                <label class="border border-[rgba(212,160,23,0.08)] p-5 rounded-[2px] bg-[var(--color-obsidian-950)] opacity-50 cursor-not-allowed flex items-start gap-3">
                                    <div class="flex items-center h-5 mt-0.5">
                                        <input type="radio"
                                               name="payment_method"
                                               value="razorpay"
                                               disabled
                                               class="w-4 h-4 text-[var(--color-obsidian-600)] focus:ring-0 cursor-not-allowed">
                                    </div>
                                    <div class="text-xs">
                                        <p class="font-semibold text-[var(--color-obsidian-400)]">Online Payment (Razorpay)</p>
                                        <p class="text-[var(--color-gold-500)] font-semibold mt-1">Currently Unavailable</p>
                                        <p class="text-[var(--color-obsidian-500)] font-light mt-1">Pay instantly with Credit Card, UPI, Netbanking, or Wallet.</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Delivery Notes --}}
                        <div class="pt-6 border-t border-[rgba(212,160,23,0.1)]">
                            <label for="notes" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                                Delivery Notes / Special Requests (Optional)
                            </label>
                            <textarea id="notes"
                                      name="notes"
                                      rows="3"
                                      placeholder="e.g. Leave with concierge, call before delivery, etc."
                                      class="input-luxury !py-2.5 !text-xs font-light">{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-1" />
                        </div>
                    </form>
                </div>
            </div>

            {{-- Right Side: Order Review Summary (4 columns) --}}
            <div class="lg:col-span-4 card-luxury p-5 sm:p-8 space-y-6">
                <h3 class="font-display text-lg tracking-wider text-[var(--color-gold-400)] uppercase pb-3 border-b border-[rgba(212,160,23,0.1)]">
                    Order Summary
                </h3>

                {{-- Products --}}
                <div class="space-y-4 max-h-72 overflow-y-auto pr-2">
                    @foreach($checkoutItems as $item)
                        @php
                            $variant = $item['variant'];
                            $mainImage = $variant->product->primary_image?->thumbnail_url ?? asset('placeholder.png');
                            $itemDetails = app(\App\Domains\Shop\Services\PricingService::class)->calculateItemDetails($variant, $item['quantity']);
                        @endphp
                        <div class="flex gap-3 items-center">
                            <div class="w-12 aspect-[3/4] bg-[var(--color-obsidian-900)] border border-[rgba(212,160,23,0.1)] overflow-hidden flex-shrink-0">
                                <img src="{{ $mainImage }}" alt="{{ $variant->product->name }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0 text-xs font-light">
                                <h4 class="text-white truncate uppercase font-semibold">{{ $variant->product->name }}</h4>
                                <p class="text-[var(--color-gold-600)] text-[0.65rem] font-medium tracking-wide">{{ $variant->name }}</p>
                                <p class="text-[var(--color-obsidian-400)] mt-0.5">Qty: {{ $item['quantity'] }}</p>
                                <p class="text-[var(--color-obsidian-400)] mt-0.5">GST / Tax: {{ number_format($itemDetails['tax_rate'], 2) }}% (₹{{ number_format($itemDetails['tax_amount']) }})</p>
                            </div>
                            <span class="text-xs text-[var(--color-gold-400)] font-semibold">₹{{ number_format($item['subtotal']) }}</span>
                        </div>
                    @endforeach
                </div>

                {{-- Totals breakdown --}}
                <div class="border-t border-[rgba(212,160,23,0.1)] pt-4 space-y-2 text-xs font-light text-[var(--color-obsidian-300)]">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span class="text-white">₹{{ number_format($totals['subtotal']) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>GST / Tax</span>
                        <span class="text-white">₹{{ number_format($totals['tax']) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Shipping Courier</span>
                        <span class="text-white">{{ $totals['shipping'] == 0 ? 'Complimentary' : '₹' . number_format($totals['shipping']) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-[rgba(212,160,23,0.1)] pt-3 text-sm font-semibold">
                        <span class="text-[var(--color-gold-400)]">Grand Total</span>
                        <span class="text-[var(--color-gold-400)]">₹{{ number_format($totals['grand_total']) }}</span>
                    </div>
                </div>

                {{-- Place Order action button --}}
                <div class="pt-4">
                    <button type="submit"
                            form="placeOrderForm"
                            class="btn-gold w-full text-center block font-semibold text-xs py-3.5 uppercase tracking-[0.15em]">
                        Place Order
                    </button>
                    <p class="text-[0.6rem] text-[var(--color-obsidian-400)] text-center tracking-wide mt-3 leading-relaxed">
                        By placing order, you agree to the WeRush bespoke purchase and shipping terms.
                    </p>
                </div>
            </div>

        </div>

        {{-- Add New Address Modal --}}
        <div x-cloak
             x-show="showAddressModal"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">
            {{-- Backdrop --}}
            <div class="fixed inset-0 bg-black/75 backdrop-blur-xs transition-opacity" @click="showAddressModal = false"></div>

            <div class="flex min-h-screen items-center justify-center p-4 text-center">
                <div x-show="showAddressModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-4"
                     class="relative w-full max-w-lg card-luxury p-5 sm:p-8 text-left bg-[var(--color-obsidian-900)] border border-[rgba(212,160,23,0.15)] shadow-2xl">
                    
                    {{-- Title --}}
                    <div class="mb-6 flex justify-between items-center border-b border-[rgba(212,160,23,0.1)] pb-3">
                        <h3 class="font-display text-base tracking-widest text-[var(--color-gold-400)] uppercase font-semibold">
                            Add Shipping Address
                        </h3>
                        <button type="button" @click="showAddressModal = false" class="text-[var(--color-obsidian-400)] hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18 18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Form posting directly --}}
                    <form method="POST" action="{{ route('shop.addresses.store') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="label" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1">Address Label</label>
                                <input type="text" id="label" name="label" required placeholder="e.g. Home, Office" class="input-luxury !py-2 !text-xs font-light">
                            </div>
                            <div>
                                <label for="recipient_name" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1">Recipient Name</label>
                                <input type="text" id="recipient_name" name="recipient_name" required placeholder="e.g. Alexander Mercer" class="input-luxury !py-2 !text-xs font-light">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="phone" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1">Contact Phone</label>
                                <input type="text" id="phone" name="phone" required placeholder="e.g. +91 9876543210" class="input-luxury !py-2 !text-xs font-light">
                            </div>
                            <div>
                                <label for="country" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1">Country</label>
                                <input type="text" id="country" name="country" required value="India" class="input-luxury !py-2 !text-xs font-light">
                            </div>
                        </div>

                        <div>
                            <label for="line1" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1">Address Line 1</label>
                            <input type="text" id="line1" name="line1" required placeholder="e.g. Flat 402, Golden Residency, Rose Lane" class="input-luxury !py-2 !text-xs font-light">
                        </div>

                        <div>
                            <label for="line2" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1">Address Line 2 (Optional)</label>
                            <input type="text" id="line2" name="line2" placeholder="e.g. Near Royal Plaza" class="input-luxury !py-2 !text-xs font-light">
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label for="city" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1">City</label>
                                <input type="text" id="city" name="city" required placeholder="Mumbai" class="input-luxury !py-2 !text-xs font-light">
                            </div>
                            <div>
                                <label for="state" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1">State</label>
                                <input type="text" id="state" name="state" required placeholder="Maharashtra" class="input-luxury !py-2 !text-xs font-light">
                            </div>
                            <div>
                                <label for="postal_code" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1">Pincode</label>
                                <input type="text" id="postal_code" name="postal_code" required placeholder="400001" class="input-luxury !py-2 !text-xs font-light">
                            </div>
                        </div>

                        <div class="flex items-center pt-2">
                            <input type="checkbox" id="is_default" name="is_default" value="1" class="w-4 h-4 text-[var(--color-gold-500)] focus:ring-0">
                            <label for="is_default" class="ml-2.5 text-xs text-[var(--color-obsidian-300)] tracking-wide">Set as default delivery address</label>
                        </div>

                        <div class="pt-4 flex justify-end gap-3 border-t border-[rgba(212,160,23,0.1)] mt-6">
                            <button type="button" @click="showAddressModal = false" class="btn-ghost !py-2 !px-4 text-xs">Cancel</button>
                            <button type="submit" class="btn-gold !py-2 !px-5 text-xs font-semibold">Save Address</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
