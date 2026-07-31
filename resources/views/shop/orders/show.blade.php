<x-app-layout>
    <x-slot name="title">Order Invoice #{{ $order->order_number }} — WeRush</x-slot>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
        
        {{-- Breadcrumb & Back action --}}
        <div class="mb-8 flex justify-between items-center text-[0.65rem] tracking-[0.2em] uppercase">
            <div class="text-[var(--color-obsidian-400)]">
                <a href="{{ route('dashboard') }}" class="hover:text-[var(--color-gold-400)]">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('shop.orders.index') }}" class="hover:text-[var(--color-gold-400)]">Orders</a>
                <span class="mx-2">/</span>
                <span class="text-[var(--color-gold-500)]">Invoice</span>
            </div>
            <a href="{{ route('shop.orders.index') }}" class="text-[var(--color-gold-500)] hover:underline">
                ← Back to List
            </a>
        </div>

        {{-- Invoice Header Card --}}
        <div class="card-luxury p-8 mb-8 relative overflow-hidden flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <span class="text-[0.55rem] tracking-[0.25em] uppercase text-[var(--color-gold-500)] font-bold">
                    Official Invoice
                </span>
                <h1 class="font-display text-2xl sm:text-3xl font-light tracking-widest text-white uppercase mt-1">
                    Order #{{ $order->order_number }}
                </h1>
                <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
                    Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <div class="bg-[rgba(212,160,23,0.06)] border border-[rgba(212,160,23,0.15)] px-4 py-2 text-center rounded-[1px]">
                    <span class="text-[0.55rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold block">Order Status</span>
                    <span class="text-xs text-white uppercase tracking-wider font-semibold block mt-0.5">{{ $order->status->label() }}</span>
                </div>
                <div class="bg-[rgba(212,160,23,0.06)] border border-[rgba(212,160,23,0.15)] px-4 py-2 text-center rounded-[1px]">
                    <span class="text-[0.55rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold block">Payment Status</span>
                    <span class="text-xs text-white uppercase tracking-wider font-semibold block mt-0.5">{{ $order->payment_status->label() }}</span>
                </div>
            </div>
        </div>

        {{-- Invoice Body Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            {{-- Ordered Items Table (8 columns) --}}
            <div class="lg:col-span-8 card-luxury p-8 space-y-6">
                <h3 class="font-display text-lg tracking-wider text-[var(--color-gold-400)] uppercase pb-3 border-b border-[rgba(212,160,23,0.1)]">
                    Items Purchased
                </h3>

                <div class="divide-y divide-[rgba(212,160,23,0.08)]">
                    @foreach($order->items as $item)
                        @php
                            $mainImage = $item->product?->primary_image?->thumbnail_url ?? asset('placeholder.png');
                        @endphp
                        <div class="flex gap-4 py-4 first:pt-0 last:pb-0 items-center">
                            {{-- Image --}}
                            <div class="w-16 aspect-[3/4] bg-[var(--color-obsidian-900)] border border-[rgba(212,160,23,0.1)] overflow-hidden flex-shrink-0">
                                <img src="{{ $mainImage }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                            </div>

                            {{-- Product meta --}}
                            <div class="flex-1 text-xs font-light">
                                <span class="text-[0.55rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold block" x-text="'{{ $item->product->brand->name ?? 'WeRush House' }}'"></span>
                                <h4 class="text-white text-sm uppercase font-semibold mt-0.5">{{ $item->product_name }}</h4>
                                <p class="text-[var(--color-gold-500)] text-[0.65rem] tracking-wider mt-0.5">{{ $item->variant_name }}</p>
                                <p class="text-[var(--color-obsidian-450)] mt-0.5">SKU: {{ $item->sku }}</p>
                            </div>

                            {{-- Quantities and subtotals --}}
                            <div class="text-right text-xs">
                                <p class="text-[var(--color-obsidian-400)] font-light">₹{{ number_format($item->unit_price) }} × {{ $item->quantity }}</p>
                                <p class="text-[var(--color-gold-400)] font-semibold mt-1">₹{{ number_format($item->subtotal) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Checkout Breakdown & Delivery Address (4 columns) --}}
            <div class="lg:col-span-4 space-y-8">
                
                {{-- Delivery Snapshot Card --}}
                <div class="card-luxury p-8 space-y-4">
                    <h3 class="font-display text-base tracking-wider text-[var(--color-gold-400)] uppercase pb-2 border-b border-[rgba(212,160,23,0.1)]">
                        Delivery Address
                    </h3>
                    <div class="text-xs text-[var(--color-obsidian-300)] space-y-1 font-light leading-relaxed">
                        <span class="font-semibold text-[var(--color-gold-400)] uppercase tracking-wider text-[0.55rem] bg-[rgba(212,160,23,0.06)] px-2 py-0.5" x-text="'{{ $order->address_snapshot['label'] ?? 'Home' }}'"></span>
                        <p class="font-semibold text-white mt-2">{{ $order->address_snapshot['recipient_name'] ?? '' }}</p>
                        <p>{{ $order->address_snapshot['line1'] ?? '' }}</p>
                        @if(!empty($order->address_snapshot['line2']))
                            <p>{{ $order->address_snapshot['line2'] }}</p>
                        @endif
                        <p>{{ $order->address_snapshot['city'] ?? '' }}, {{ $order->address_snapshot['state'] ?? '' }} - {{ $order->address_snapshot['postal_code'] ?? '' }}</p>
                        <p class="text-[var(--color-obsidian-400)]">Tel: {{ $order->address_snapshot['phone'] ?? '' }}</p>
                    </div>
                </div>

                {{-- Pricing Breakdown Invoice Totals Card --}}
                <div class="card-luxury p-8 space-y-4">
                    <h3 class="font-display text-base tracking-wider text-[var(--color-gold-400)] uppercase pb-2 border-b border-[rgba(212,160,23,0.1)]">
                        Payment & Totals
                    </h3>

                    <div class="text-xs text-[var(--color-obsidian-300)] space-y-2.5 font-light">
                        <div class="flex justify-between border-b border-[rgba(212,160,23,0.05)] pb-2">
                            <span>Payment Method</span>
                            <span class="text-white uppercase tracking-wider text-[0.65rem] font-semibold">{{ $order->payment_method->label() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="text-white">₹{{ number_format($order->subtotal) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Luxury GST (18%)</span>
                            <span class="text-white">₹{{ number_format($order->tax_amount) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Shipping Courier</span>
                            <span class="text-white">{{ $order->shipping_amount == 0 ? 'Complimentary' : '₹' . number_format($order->shipping_amount) }}</span>
                        </div>
                        <div class="flex justify-between border-t border-[rgba(212,160,23,0.1)] pt-3 text-sm font-semibold">
                            <span class="text-[var(--color-gold-400)]">Total Paid</span>
                            <span class="text-[var(--color-gold-400)]">₹{{ number_format($order->total) }}</span>
                        </div>
                    </div>

                    @if($order->notes)
                        <div class="border-t border-[rgba(212,160,23,0.1)] pt-4">
                            <span class="text-[0.55rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold block mb-1">Customer Notes</span>
                            <p class="text-xs text-[var(--color-obsidian-400)] font-light leading-relaxed">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
