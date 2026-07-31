@extends('layouts.admin')

@section('title', 'Manage Order Ref #' . $order->order_number)
@section('heading', 'Order Details')

@section('content')
    <div class="mb-8 flex justify-between items-center text-[0.65rem] tracking-[0.2em] uppercase">
        <div class="text-[var(--color-obsidian-400)]">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[var(--color-gold-400)]">Admin</a>
            <span class="mx-2">/</span>
            <a href="{{ route('admin.orders.index') }}" class="hover:text-[var(--color-gold-400)]">Orders</a>
            <span class="mx-2">/</span>
            <span class="text-[var(--color-gold-500)]">Ref #{{ $order->order_number }}</span>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-[var(--color-gold-500)] hover:underline">
            ← Back to Orders
        </a>
    </div>

    {{-- Details Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Left Section: Items and Snapshot details (8 columns) --}}
        <div class="lg:col-span-8 space-y-6">
            
            {{-- Client Info & Snapshot --}}
            <div class="card-luxury p-8">
                <h3 class="font-display text-lg tracking-wider text-[var(--color-gold-400)] uppercase pb-3 border-b border-[rgba(212,160,23,0.1)] mb-4">
                    Client & Courier Details
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
                    <div class="space-y-1">
                        <span class="text-[0.6rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold block mb-1">Purchaser Profile</span>
                        <p class="font-semibold text-white">{{ $order->user->name }}</p>
                        <p class="text-[var(--color-obsidian-400)]">{{ $order->user->email }}</p>
                        <p class="text-[var(--color-obsidian-400)]">Role: {{ $order->user->role->value }}</p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-[0.6rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold block mb-1">Shipping Destination</span>
                        <span class="font-semibold text-[var(--color-gold-500)] uppercase tracking-wider text-[0.55rem] bg-[rgba(212,160,23,0.06)] px-2 py-0.5" x-text="'{{ $order->address_snapshot['label'] ?? 'Home' }}'"></span>
                        <p class="font-semibold text-white mt-1.5">{{ $order->address_snapshot['recipient_name'] ?? '' }}</p>
                        <p>{{ $order->address_snapshot['line1'] ?? '' }}</p>
                        @if(!empty($order->address_snapshot['line2']))
                            <p>{{ $order->address_snapshot['line2'] }}</p>
                        @endif
                        <p>{{ $order->address_snapshot['city'] ?? '' }}, {{ $order->address_snapshot['state'] ?? '' }} - {{ $order->address_snapshot['postal_code'] ?? '' }}</p>
                        <p class="text-[var(--color-obsidian-400)]">Tel: {{ $order->address_snapshot['phone'] ?? '' }}</p>
                    </div>
                </div>
            </div>

            {{-- Items List --}}
            <div class="card-luxury p-8">
                <h3 class="font-display text-lg tracking-wider text-[var(--color-gold-400)] uppercase pb-3 border-b border-[rgba(212,160,23,0.1)] mb-4">
                    Fragrances Purchased
                </h3>
                <div class="divide-y divide-[rgba(212,160,23,0.08)]">
                    @foreach($order->items as $item)
                        @php
                            $mainImage = $item->product?->primary_image?->thumbnail_url ?? asset('placeholder.png');
                        @endphp
                        <div class="flex gap-4 py-4 first:pt-0 last:pb-0 items-center text-xs">
                            <div class="w-12 aspect-[3/4] bg-[var(--color-obsidian-900)] border border-[rgba(212,160,23,0.1)] overflow-hidden flex-shrink-0">
                                <img src="{{ $mainImage }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0 font-light">
                                <h4 class="text-white uppercase font-semibold">{{ $item->product_name }}</h4>
                                <p class="text-[var(--color-gold-500)] text-[0.65rem] tracking-wider mt-0.5">{{ $item->variant_name }}</p>
                                <p class="text-[var(--color-obsidian-450)] mt-0.5">SKU: {{ $item->sku }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[var(--color-obsidian-400)]">₹{{ number_format($item->unit_price) }} × {{ $item->quantity }}</p>
                                <p class="text-[var(--color-gold-400)] font-semibold mt-0.5">₹{{ number_format($item->subtotal) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- Right Section: Order Actions Form and Status panel (4 columns) --}}
        <div class="lg:col-span-4 space-y-6">
            
            {{-- Status Update Form Card --}}
            <div class="card-luxury p-8 space-y-4">
                <h3 class="font-display text-base tracking-wider text-[var(--color-gold-400)] uppercase pb-2 border-b border-[rgba(212,160,23,0.1)]">
                    Update Order Status
                </h3>

                <form method="POST" action="{{ route('admin.orders.update_status', $order->id) }}" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label for="status" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                            Order Status
                        </label>
                        <div class="relative">
                            <select name="status" id="status" class="w-full bg-[var(--color-obsidian-900)] text-[var(--color-obsidian-200)] border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2.5 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)] transition-colors appearance-none cursor-pointer">
                                @foreach(\App\Enums\OrderStatus::cases() as $os)
                                    <option value="{{ $os->value }}" {{ $order->status === $os ? 'selected' : '' }}>{{ $os->label() }}</option>
                                @endforeach
                            </select>
                            <div class="absolute right-3.5 top-3.5 text-[var(--color-gold-600)] pointer-events-none">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="payment_status" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                            Payment Status
                        </label>
                        <div class="relative">
                            <select name="payment_status" id="payment_status" class="w-full bg-[var(--color-obsidian-900)] text-[var(--color-obsidian-200)] border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2.5 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)] transition-colors appearance-none cursor-pointer">
                                @foreach(\App\Enums\PaymentStatus::cases() as $ps)
                                    <option value="{{ $ps->value }}" {{ $order->payment_status === $ps ? 'selected' : '' }}>{{ $ps->label() }}</option>
                                @endforeach
                            </select>
                            <div class="absolute right-3.5 top-3.5 text-[var(--color-gold-600)] pointer-events-none">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="btn-gold w-full text-center py-2.5 font-semibold uppercase tracking-wider text-[0.65rem]">
                            Save Statuses
                        </button>
                    </div>
                </form>
            </div>

            {{-- Summary Breakdown --}}
            <div class="card-luxury p-8 space-y-4">
                <h3 class="font-display text-base tracking-wider text-[var(--color-gold-400)] uppercase pb-2 border-b border-[rgba(212,160,23,0.1)]">
                    Pricing & Totals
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
                        <span class="text-[var(--color-gold-400)]">Total Placed</span>
                        <span class="text-[var(--color-gold-400)]">₹{{ number_format($order->total) }}</span>
                    </div>
                </div>

                @if($order->notes)
                    <div class="border-t border-[rgba(212,160,23,0.1)] pt-4">
                        <span class="text-[0.55rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold block mb-1">Customer Notes</span>
                        <p class="text-xs text-[var(--color-obsidian-450)] font-light leading-relaxed">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>

        </div>

    </div>
@endsection
