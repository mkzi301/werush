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
        <div class="card-luxury p-5 sm:p-8 mb-8 relative overflow-hidden flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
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

        {{-- Horizontal Timeline Steps Tracker --}}
        <div class="card-luxury p-5 sm:p-8 mb-8">
            @if(in_array($order->status, [\App\Enums\OrderStatus::Cancelled, \App\Enums\OrderStatus::Refunded], true))
                <div class="flex items-center gap-3 text-red-500 font-semibold text-xs uppercase tracking-wider">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                    </svg>
                    <span>This Order Has Been {{ $order->status->label() }}</span>
                </div>
            @else
                @php
                    $steps = [
                        ['label' => 'Placed', 'active' => true],
                        ['label' => 'Paid', 'active' => in_array($order->status, [\App\Enums\OrderStatus::Paid, \App\Enums\OrderStatus::Processing, \App\Enums\OrderStatus::Packed, \App\Enums\OrderStatus::Shipped, \App\Enums\OrderStatus::Delivered], true) || $order->payment_status === \App\Enums\PaymentStatus::Paid],
                        ['label' => 'Packed', 'active' => in_array($order->status, [\App\Enums\OrderStatus::Packed, \App\Enums\OrderStatus::Shipped, \App\Enums\OrderStatus::Delivered], true)],
                        ['label' => 'Shipped', 'active' => in_array($order->status, [\App\Enums\OrderStatus::Shipped, \App\Enums\OrderStatus::Delivered], true)],
                        ['label' => 'Delivered', 'active' => $order->status === \App\Enums\OrderStatus::Delivered],
                    ];
                @endphp
                <div class="flex flex-row justify-between items-center text-[0.55rem] tracking-wider uppercase font-semibold text-center overflow-x-auto py-2">
                    @foreach($steps as $idx => $step)
                        <div class="flex flex-col items-center flex-1 min-w-[60px] relative">
                            <div class="w-7 h-7 rounded-full flex items-center justify-center border-2 font-mono text-[0.7rem] z-10 transition-all duration-300
                                {{ $step['active'] ? 'bg-[var(--color-gold-500)] border-[var(--color-gold-500)] text-black font-semibold' : 'border-zinc-700 text-zinc-500 bg-[var(--color-obsidian-950)]' }}">
                                {{ $idx + 1 }}
                            </div>
                            <span class="mt-2.5 block {{ $step['active'] ? 'text-white' : 'text-zinc-500 font-light' }}">{{ $step['label'] }}</span>
                        </div>
                        @if($idx < count($steps) - 1)
                            <div class="h-[1px] flex-1 min-w-[20px] self-start mt-3.5 transition-all duration-300 {{ $steps[$idx+1]['active'] ? 'bg-[var(--color-gold-500)]' : 'bg-zinc-800' }}"></div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Invoice Body Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            {{-- Ordered Items Table (8 columns) --}}
            <div class="lg:col-span-8 card-luxury p-5 sm:p-8 space-y-6">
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
                                <p class="text-[var(--color-obsidian-400)] mt-0.5">GST / Tax: {{ number_format($item->tax_rate, 2) }}% (₹{{ number_format($item->tax_amount) }})</p>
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
            <div class="lg:col-span-4 space-y-6">
                
                {{-- Delivery Snapshot Card --}}
                <div class="card-luxury p-5 sm:p-8 space-y-4">
                    <h3 class="font-display text-base tracking-wider text-[var(--color-gold-400)] uppercase pb-2 border-b border-[rgba(212,160,23,0.1)]">
                        Delivery Address
                    </h3>
                    <div class="text-xs text-[var(--color-obsidian-300)] space-y-1 font-light leading-relaxed">
                        <span class="font-semibold text-[var(--color-gold-400)] uppercase tracking-wider text-[0.55rem] bg-[rgba(212,160,23,0.06)] px-2 py-0.5">{{ $order->address_snapshot['label'] ?? 'Home' }}</span>
                        <p class="font-semibold text-white mt-2">{{ $order->address_snapshot['recipient_name'] ?? '' }}</p>
                        <p>{{ $order->address_snapshot['line1'] ?? '' }}</p>
                        @if(!empty($order->address_snapshot['line2']))
                            <p>{{ $order->address_snapshot['line2'] }}</p>
                        @endif
                        <p>{{ $order->address_snapshot['city'] ?? '' }}, {{ $order->address_snapshot['state'] ?? '' }} - {{ $order->address_snapshot['postal_code'] ?? '' }}</p>
                        <p class="text-[var(--color-obsidian-400)]">Tel: {{ $order->address_snapshot['phone'] ?? '' }}</p>
                    </div>
                </div>

                {{-- Courier Logistics tracking --}}
                @if($order->courier && $order->tracking_number)
                    <div class="card-luxury p-5 sm:p-8 space-y-4">
                        <h3 class="font-display text-base tracking-wider text-[var(--color-gold-400)] uppercase pb-2 border-b border-[rgba(212,160,23,0.1)]">
                            Logistic Courier Tracking
                        </h3>
                        <div class="text-xs font-light space-y-2">
                            <p class="text-[var(--color-obsidian-300)]">
                                Your order has been dispatched via <strong class="text-white">{{ $order->courier->label() }}</strong>.
                            </p>
                            <p class="text-[var(--color-obsidian-400)]">
                                Tracking Code: <span class="text-[var(--color-gold-400)] tracking-wider font-semibold select-all">{{ $order->tracking_number }}</span>
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Pricing Breakdown Invoice Totals Card --}}
                <div class="card-luxury p-5 sm:p-8 space-y-4">
                    <h3 class="font-display text-base tracking-wider text-[var(--color-gold-400)] uppercase pb-2 border-b border-[rgba(212,160,23,0.1)]">
                        Payment & Totals
                    </h3>

                    <div class="text-xs text-[var(--color-obsidian-300)] space-y-2.5 font-light">
                        <div class="flex justify-between border-b border-[rgba(212,160,23,0.05)] pb-2">
                            <span>Payment Method</span>
                            <span class="text-white uppercase tracking-wider text-[0.65rem] font-semibold">{{ $order->payment_method->label() }}</span>
                        </div>
                        @if($order->invoice_number)
                            <div class="flex justify-between border-b border-[rgba(212,160,23,0.05)] pb-2">
                                <span>Invoice Reference</span>
                                <span class="text-[var(--color-gold-400)] text-[0.65rem] font-semibold tracking-wider">{{ $order->invoice_number }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="text-white">₹{{ number_format($order->subtotal) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>GST / Tax</span>
                            <span class="text-white">₹{{ number_format($order->tax_amount) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Shipping Courier</span>
                            <span class="text-white">{{ $order->shipping_amount == 0 ? 'Complimentary' : '₹' . number_format($order->shipping_amount) }}</span>
                        </div>
                        @if($order->discount_amount > 0)
                            <div class="flex justify-between">
                                <span>Discount</span>
                                <span class="text-emerald-400">-₹{{ number_format($order->discount_amount) }}</span>
                            </div>
                        @endif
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

                <div class="flex flex-col gap-3">
                    @if($order->payment_method === \App\Enums\PaymentMethod::CashOnDelivery && $order->status === \App\Enums\OrderStatus::Pending && $order->payment_status === \App\Enums\PaymentStatus::Pending && !empty($whatsappUrl))
                        <a href="{{ $whatsappUrl }}" target="_blank" class="w-full text-center py-3 text-white border border-green-700 bg-green-950/20 hover:bg-green-950/40 transition-all font-semibold uppercase tracking-wider text-[0.65rem] flex items-center justify-center gap-2 rounded-[1px] animate-pulse">
                            <svg class="w-4 h-4 text-green-500 fill-current" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.731-1.456L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.625 1.45h.007c5.589 0 10.133-4.514 10.136-10.086.002-2.699-1.047-5.236-2.952-7.143C16.56 1.468 14.032.418 11.99.418c-5.592 0-10.14 4.512-10.143 10.087-.001 1.911.499 3.778 1.447 5.39L2.245 20.9l5.225-1.372c.321.144.664.275 1.05.378l.128-.752zm-.058-.002zm11.758-7.989c-.279-.14-1.648-.812-1.9-.904-.253-.092-.437-.138-.621.14-.184.277-.712.904-.873 1.09-.161.185-.322.208-.601.068-.278-.14-1.176-.433-2.241-1.383-.829-.74-1.389-1.652-1.552-1.93-.162-.279-.017-.43.122-.569.124-.125.279-.325.419-.487.14-.163.187-.279.279-.465.093-.186.047-.349-.023-.489-.07-.14-.621-1.498-.85-2.055-.224-.54-.469-.465-.621-.472l-.53-.008c-.184 0-.483.07-.736.349-.253.279-.966.944-.966 2.302 0 1.358.989 2.67 1.127 2.855.138.186 1.948 2.974 4.717 4.168.659.284 1.174.454 1.575.581.662.21 1.265.18 1.742.11.53-.078 1.648-.673 1.878-1.322.23-.65.23-1.207.161-1.322-.069-.116-.253-.185-.532-.325z"/>
                            </svg>
                            <span>Continue to WhatsApp</span>
                        </a>
                    @endif

                    @if($order->payment_status === \App\Enums\PaymentStatus::Pending && $order->payment_method->requiresOnlinePayment())
                        <a href="{{ route('shop.payments.pay', $order->id) }}" class="btn-gold text-center py-3 font-semibold uppercase tracking-wider text-[0.65rem]">
                            Complete Payment Checkout
                        </a>
                    @endif

                    @if($order->invoice_number)
                        <a href="{{ route('shop.orders.invoice', $order->id) }}" target="_blank" class="btn-gold text-center py-3 font-semibold uppercase tracking-wider text-[0.65rem]">
                            Print Tax Invoice
                        </a>
                    @endif

                    <form action="{{ route('shop.orders.buy_again', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-luxury w-full text-center py-3 font-semibold uppercase tracking-wider text-[0.65rem]">
                            Buy Again
                        </button>
                    </form>

                    @if($order->isCancellable())
                        <form action="{{ route('shop.orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order? This action cannot be undone.');">
                            @csrf
                            <button type="submit" class="w-full text-center py-3 text-red-500 border border-red-900/30 bg-red-950/10 hover:bg-red-950/30 transition-all font-semibold uppercase tracking-wider text-[0.65rem]">
                                Cancel Order
                            </button>
                        </form>
                    @endif
                </div>
            </div>

        </div>
    </div>

    @if(session('whatsapp_url'))
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                setTimeout(() => {
                    window.location.href = "{{ session('whatsapp_url') }}";
                }, 800);
            });
        </script>
    @endif
</x-app-layout>
