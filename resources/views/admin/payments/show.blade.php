<x-app-layout>
    <x-slot name="title">Payment Detail #{{ $payment->transaction_reference }} — WeRush</x-slot>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12 space-y-8">
        
        {{-- Breadcrumbs --}}
        <div class="mb-4 flex justify-between items-center text-[0.65rem] tracking-[0.2em] uppercase">
            <div class="text-[var(--color-obsidian-400)]">
                <a href="{{ route('dashboard') }}" class="hover:text-[var(--color-gold-400)]">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('admin.payments.index') }}" class="hover:text-[var(--color-gold-400)]">Payments</a>
                <span class="mx-2">/</span>
                <span class="text-[var(--color-gold-500)]">Transaction Detail</span>
            </div>
            <a href="{{ route('admin.payments.index') }}" class="text-[var(--color-gold-500)] hover:underline">
                ← Back to List
            </a>
        </div>

        {{-- Session Header --}}
        <div class="card-luxury p-8 relative overflow-hidden flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <span class="text-[0.55rem] tracking-[0.25em] uppercase text-[var(--color-gold-500)] font-bold">
                    Gateway Transaction Ledger
                </span>
                <h1 class="font-display text-2xl font-light tracking-widest text-white uppercase mt-1">
                    {{ $payment->transaction_reference }}
                </h1>
                <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
                    Created on {{ $payment->created_at->format('F d, Y \a\t h:i A') }}
                </p>
            </div>

            <div class="bg-[rgba(212,160,23,0.06)] border border-[rgba(212,160,23,0.15)] px-4 py-2 text-center rounded-[1px]">
                <span class="text-[0.55rem] tracking-[0.2em] uppercase text-[var(--color-gold-600)] font-semibold block">Status</span>
                <span class="text-xs text-white uppercase tracking-wider font-semibold block mt-0.5">{{ $payment->status->label() }}</span>
            </div>
        </div>

        {{-- Detail Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            {{-- Ledger Details & Payload --}}
            <div class="lg:col-span-8 space-y-6">
                
                {{-- Payment Metadata --}}
                <div class="card-luxury p-8 space-y-4">
                    <h3 class="font-display text-base tracking-wider text-[var(--color-gold-400)] uppercase pb-2 border-b border-[rgba(212,160,23,0.1)]">
                        Transaction Metadata
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs font-light">
                        <div>
                            <span class="text-[var(--color-obsidian-450)] block">Order Number</span>
                            <a href="{{ route('admin.orders.show', $payment->order_id) }}" class="text-white hover:underline font-semibold uppercase mt-0.5 block">
                                #{{ $payment->order->order_number }}
                            </a>
                        </div>
                        <div>
                            <span class="text-[var(--color-obsidian-450)] block">Payment ID</span>
                            <span class="text-white font-mono select-all mt-0.5 block">{{ $payment->payment_id }}</span>
                        </div>
                        <div>
                            <span class="text-[var(--color-obsidian-450)] block">Gateway Provider</span>
                            <span class="text-white font-semibold uppercase tracking-wider mt-0.5 block">{{ $payment->provider }}</span>
                        </div>
                        <div>
                            <span class="text-[var(--color-obsidian-450)] block">Provider Payment ID</span>
                            <span class="text-white font-mono select-all mt-0.5 block">{{ $payment->provider_payment_id ?? 'None' }}</span>
                        </div>
                        <div>
                            <span class="text-[var(--color-obsidian-450)] block">Provider Order ID</span>
                            <span class="text-white font-mono select-all mt-0.5 block">{{ $payment->provider_order_id ?? 'None' }}</span>
                        </div>
                        <div>
                            <span class="text-[var(--color-obsidian-450)] block">Captured Amount</span>
                            <span class="text-[var(--color-gold-400)] font-semibold mt-0.5 block">₹{{ number_format($payment->amount) }} {{ $payment->currency }}</span>
                        </div>
                    </div>
                </div>

                {{-- Gateway Raw JSON Log --}}
                <div class="card-luxury p-8 space-y-4">
                    <h3 class="font-display text-base tracking-wider text-[var(--color-gold-400)] uppercase pb-2 border-b border-[rgba(212,160,23,0.1)]">
                        Gateway Response Logs
                    </h3>
                    <pre class="bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.08)] rounded-[1px] p-4 text-[0.65rem] font-mono text-zinc-400 overflow-x-auto whitespace-pre-wrap select-all">{{ json_encode($payment->gateway_response, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>

            {{-- Audit Timeline & Actions --}}
            <div class="lg:col-span-4 space-y-6">
                
                {{-- Refunds Management Action --}}
                @if($payment->status === \App\Enums\PaymentStatus::Paid)
                    <div class="card-luxury p-8 space-y-4">
                        <h3 class="font-display text-base tracking-wider text-[var(--color-gold-400)] uppercase pb-2 border-b border-[rgba(212,160,23,0.1)]">
                            Process Refund
                        </h3>

                        <form action="{{ route('admin.payments.refund', $payment->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to process a full refund for this payment? This will restore inventory stock to active product variants.');" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-[0.6rem] uppercase tracking-widest text-[var(--color-obsidian-400)] mb-1">Reason for Refund</label>
                                <textarea name="reason" rows="3" placeholder="Customer return, item out of stock, checkout cancel request..." class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.15)] rounded-[1px] text-xs text-white px-3 py-2 focus:border-[var(--color-gold-500)] focus:ring-0"></textarea>
                            </div>

                            <button type="submit" class="w-full border border-red-900/30 bg-red-950/15 hover:bg-red-950/25 text-red-500 py-3 text-center uppercase tracking-wider text-[0.65rem] font-semibold transition-all">
                                Process Refund
                            </button>
                        </form>
                    </div>
                @endif

                {{-- Payment History Timeline --}}
                <div class="card-luxury p-8 space-y-4">
                    <h3 class="font-display text-base tracking-wider text-[var(--color-gold-400)] uppercase pb-2 border-b border-[rgba(212,160,23,0.1)]">
                        Audit Trail
                    </h3>

                    <div class="relative pl-4 border-l border-[rgba(212,160,23,0.1)] space-y-4">
                        @foreach($payment->histories as $history)
                            <div class="relative text-xs">
                                <div class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full border border-[var(--color-gold-500)] bg-[var(--color-obsidian-950)]"></div>
                                <div class="flex justify-between items-center text-[0.65rem] text-[var(--color-obsidian-400)]">
                                    <span>{{ $history->created_at->format('M d, Y h:i A') }}</span>
                                    <span>by {{ $history->user->name ?? 'System Gateway' }}</span>
                                </div>
                                <p class="text-white mt-1 leading-normal font-light">{{ $history->notes }}</p>
                                <div class="mt-1 flex items-center gap-1.5 text-[0.55rem] tracking-wider uppercase font-semibold text-[var(--color-gold-600)]">
                                    <span>{{ $history->from_status->label() }}</span>
                                    <span>→</span>
                                    <span>{{ $history->to_status->label() }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
