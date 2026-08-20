<x-app-layout>
    <x-slot name="title">Luxury Order Checkout — WeRush</x-slot>

    <div class="max-w-4xl mx-auto px-6 lg:px-8 py-12">
        <div class="mb-8 flex justify-between items-center text-[0.65rem] tracking-[0.2em] uppercase">
            <div class="text-[var(--color-obsidian-400)]">
                <a href="{{ route('dashboard') }}" class="hover:text-[var(--color-gold-400)]">Dashboard</a>
                <span class="mx-2">/</span>
                <span class="text-[var(--color-gold-500)]">Secure Payment Gateway</span>
            </div>
            <a href="{{ route('shop.orders.show', $order->id) }}" class="text-[var(--color-gold-500)] hover:underline">
                ← Return to Order details
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
            
            {{-- Order Summary Panel --}}
            <div class="md:col-span-7 card-luxury p-8 space-y-6">
                <span class="text-[0.55rem] tracking-[0.25em] uppercase text-[var(--color-gold-500)] font-bold">
                    Checkout Summary
                </span>
                <h1 class="font-display text-2xl font-light tracking-widest text-white uppercase mt-1">
                    Order #{{ $order->order_number }}
                </h1>

                <div class="divide-y divide-[rgba(212,160,23,0.08)]">
                    @foreach($order->items as $item)
                        <div class="flex justify-between items-center py-3 first:pt-0">
                            <div class="text-xs font-light text-[var(--color-obsidian-200)]">
                                <span class="font-semibold text-white uppercase block text-[0.7rem]">{{ $item->product_name }}</span>
                                <span class="text-[var(--color-gold-500)] text-[0.6rem] block">{{ $item->variant_name }}</span>
                                <span class="text-[var(--color-obsidian-450)]">Qty: {{ $item->quantity }}</span>
                            </div>
                            <span class="text-xs font-semibold text-[var(--color-gold-400)]">₹{{ number_format($item->subtotal) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-[rgba(212,160,23,0.1)] pt-4 flex justify-between items-center">
                    <span class="text-xs uppercase tracking-wider text-[var(--color-gold-500)] font-semibold">Total Amount</span>
                    <span class="text-lg font-bold text-[var(--color-gold-400)]">₹{{ number_format($order->total) }}</span>
                </div>
            </div>

            {{-- Checkout Actions Panel --}}
            <div class="md:col-span-5 space-y-6">
                <div class="card-luxury p-8 space-y-6 text-center">
                    <div class="w-12 h-12 mx-auto rounded-full bg-[rgba(212,160,23,0.06)] border border-[rgba(212,160,23,0.15)] flex items-center justify-center">
                        <svg class="w-6 h-6 text-[var(--color-gold-500)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-white">WeRush Secure Gateway</h2>
                        <p class="text-xs text-[var(--color-obsidian-400)] font-light mt-1">Transaction Ref: {{ $payment->transaction_reference }}</p>
                    </div>

                    <div class="bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.1)] p-4 text-xs font-light text-left space-y-2">
                        <div class="flex justify-between">
                            <span class="text-[var(--color-obsidian-400)]">Session Status</span>
                            <span class="uppercase font-semibold text-[var(--color-gold-400)] tracking-wider">{{ $payment->status->label() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[var(--color-obsidian-400)]">Provider Driver</span>
                            <span class="uppercase font-semibold text-white tracking-wider">{{ $payment->provider }}</span>
                        </div>
                    </div>

                    {{-- Mock Sandbox Actions --}}
                    @if($payment->provider === 'mock')
                        <div class="space-y-3 pt-2">
                            <span class="text-[0.55rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold block">
                                Sandbox Control Panel
                            </span>

                            <form action="{{ route('shop.payments.mock.success', $payment->payment_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full btn-gold py-3 text-center uppercase tracking-wider text-[0.65rem] font-semibold">
                                    Pay Successfully
                                </button>
                            </form>

                            <form action="{{ route('shop.payments.mock.fail', $payment->payment_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full border border-red-900/30 bg-red-950/10 hover:bg-red-950/20 text-red-500 py-3 text-center uppercase tracking-wider text-[0.65rem] font-semibold transition-all">
                                    Fail Payment
                                </button>
                            </form>

                            <form action="{{ route('shop.payments.mock.cancel', $payment->payment_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full border border-zinc-700 bg-zinc-900/10 hover:bg-zinc-800/20 text-zinc-400 py-3 text-center uppercase tracking-wider text-[0.65rem] font-semibold transition-all">
                                    Cancel Session
                                </button>
                            </form>
                        </div>
                    @else
                        {{-- Placeholder for external drivers --}}
                        <div class="p-4 border border-[rgba(212,160,23,0.1)] text-center text-xs text-[var(--color-gold-500)] font-light">
                            Loading secure online payment popup...
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
