<x-app-layout>
    <x-slot name="title">My Payment History — WeRush</x-slot>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12 space-y-8">
        
        {{-- Breadcrumb --}}
        <div class="mb-4 flex justify-between items-center text-[0.65rem] tracking-[0.2em] uppercase">
            <div class="text-[var(--color-obsidian-400)]">
                <a href="{{ route('dashboard') }}" class="hover:text-[var(--color-gold-400)]">Dashboard</a>
                <span class="mx-2">/</span>
                <span class="text-[var(--color-gold-500)]">Payment History</span>
            </div>
            <a href="{{ route('shop.orders.index') }}" class="text-[var(--color-gold-500)] hover:underline">
                View My Orders
            </a>
        </div>

        {{-- Header --}}
        <div>
            <span class="text-[0.55rem] tracking-[0.25em] uppercase text-[var(--color-gold-500)] font-bold">
                Store Account
            </span>
            <h1 class="font-display text-2xl font-light tracking-widest text-white uppercase mt-1">
                Transaction History
            </h1>
        </div>

        {{-- Payment List Table Card --}}
        <div class="card-luxury overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[rgba(212,160,23,0.1)] text-[0.55rem] uppercase tracking-[0.2em] text-[var(--color-gold-500)] font-semibold">
                            <th class="p-4">Reference</th>
                            <th class="p-4">Order Number</th>
                            <th class="p-4">Amount</th>
                            <th class="p-4">Gateway</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Date</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[rgba(212,160,23,0.06)] text-xs text-[var(--color-obsidian-300)]">
                        @forelse($payments as $payment)
                            <tr class="hover:bg-[rgba(212,160,23,0.02)] transition-colors">
                                <td class="p-4 font-mono select-all">{{ $payment->transaction_reference }}</td>
                                <td class="p-4 uppercase tracking-wider font-semibold">
                                    <a href="{{ route('shop.orders.show', $payment->order_id) }}" class="text-white hover:underline">
                                        #{{ $payment->order->order_number }}
                                    </a>
                                </td>
                                <td class="p-4 font-semibold text-white">₹{{ number_format($payment->amount) }}</td>
                                <td class="p-4 uppercase tracking-wider text-[0.65rem]">{{ $payment->provider }}</td>
                                <td class="p-4">
                                    <span class="text-[0.55rem] tracking-wider uppercase font-semibold border px-2 py-0.5 rounded-[1px]
                                        @if($payment->status === \App\Enums\PaymentStatus::Paid) border-emerald-900 bg-emerald-950/20 text-emerald-400
                                        @elseif($payment->status === \App\Enums\PaymentStatus::Refunded) border-zinc-700 bg-zinc-800/20 text-zinc-400
                                        @elseif($payment->status === \App\Enums\PaymentStatus::Failed) border-red-900/30 bg-red-950/15 text-red-500
                                        @else border-yellow-900/30 bg-yellow-950/15 text-yellow-500 @endif">
                                        {{ $payment->status->label() }}
                                    </span>
                                </td>
                                <td class="p-4 font-light text-[var(--color-obsidian-400)]">
                                    {{ $payment->created_at->format('M d, Y h:i A') }}
                                </td>
                                <td class="p-4 text-right">
                                    @if(in_array($payment->status, [\App\Enums\PaymentStatus::Failed, \App\Enums\PaymentStatus::Cancelled], true))
                                        <form action="{{ route('shop.payments.retry', $payment->payment_id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-[var(--color-gold-500)] hover:underline font-semibold uppercase tracking-wider text-[0.65rem]">
                                                Retry Payment
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('shop.orders.show', $payment->order_id) }}" class="text-white hover:underline uppercase tracking-wider text-[0.65rem]">
                                            View Order
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center font-light text-[var(--color-obsidian-450)]">
                                    You have no recorded transaction entries.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($payments->hasPages())
                <div class="p-4 border-t border-[rgba(212,160,23,0.1)] bg-[var(--color-obsidian-950)]">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
