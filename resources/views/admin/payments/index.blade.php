<x-app-layout>
    <x-slot name="title">Admin Payments Dashboard — WeRush</x-slot>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12 space-y-8">
        
        {{-- Breadcrumbs & Header --}}
        <div class="flex justify-between items-center">
            <div>
                <span class="text-[0.55rem] tracking-[0.25em] uppercase text-[var(--color-gold-500)] font-bold">
                    Administration
                </span>
                <h1 class="font-display text-2xl sm:text-3xl font-light tracking-widest text-white uppercase mt-1">
                    Payments Ledger
                </h1>
            </div>
        </div>

        {{-- Statistics Aggregate Boxes --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card-luxury p-6 flex flex-col justify-between">
                <span class="text-[0.55rem] tracking-[0.2em] uppercase text-[var(--color-obsidian-400)] font-semibold">Total Sessions</span>
                <span class="text-2xl font-semibold text-white mt-2 font-mono">{{ number_format($stats->total_count) }}</span>
            </div>
            <div class="card-luxury p-6 flex flex-col justify-between">
                <span class="text-[0.55rem] tracking-[0.2em] uppercase text-emerald-400 font-semibold">Captured Revenue</span>
                <span class="text-2xl font-semibold text-emerald-400 mt-2 font-mono">₹{{ number_format($stats->total_captured) }}</span>
            </div>
            <div class="card-luxury p-6 flex flex-col justify-between">
                <span class="text-[0.55rem] tracking-[0.2em] uppercase text-zinc-400 font-semibold">Total Refunded</span>
                <span class="text-2xl font-semibold text-zinc-400 mt-2 font-mono">₹{{ number_format($stats->total_refunded) }}</span>
            </div>
            <div class="card-luxury p-6 flex flex-col justify-between">
                <span class="text-[0.55rem] tracking-[0.2em] uppercase text-red-400 font-semibold">Failed Payments</span>
                <span class="text-2xl font-semibold text-red-400 mt-2 font-mono">{{ number_format($stats->failed_count) }}</span>
            </div>
        </div>

        {{-- Filters Search Card --}}
        <div class="card-luxury p-6">
            <form action="{{ route('admin.payments.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-3">
                    <label class="block text-[0.6rem] uppercase tracking-widest text-[var(--color-obsidian-400)] mb-1">Search Keywords</label>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Ref, ID, Customer, Email..." class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.15)] rounded-[1px] text-xs text-white px-3 py-2 focus:border-[var(--color-gold-500)] focus:ring-0">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[0.6rem] uppercase tracking-widest text-[var(--color-obsidian-400)] mb-1">Gateway Status</label>
                    <select name="status" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.15)] rounded-[1px] text-xs text-white px-3 py-2 focus:border-[var(--color-gold-500)] focus:ring-0">
                        <option value="">All Statuses</option>
                        @foreach(\App\Enums\PaymentStatus::cases() as $case)
                            <option value="{{ $case->value }}" {{ ($filters['status'] ?? '') === $case->value ? 'selected' : '' }}>{{ $case->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[0.6rem] uppercase tracking-widest text-[var(--color-obsidian-400)] mb-1">Provider Driver</label>
                    <select name="provider" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.15)] rounded-[1px] text-xs text-white px-3 py-2 focus:border-[var(--color-gold-500)] focus:ring-0">
                        <option value="">All Providers</option>
                        <option value="mock" {{ ($filters['provider'] ?? '') === 'mock' ? 'selected' : '' }}>Mock</option>
                        <option value="razorpay" {{ ($filters['provider'] ?? '') === 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[0.6rem] uppercase tracking-widest text-[var(--color-obsidian-400)] mb-1">From Date</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.15)] rounded-[1px] text-xs text-white px-3 py-2 focus:border-[var(--color-gold-500)] focus:ring-0">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[0.6rem] uppercase tracking-widest text-[var(--color-obsidian-400)] mb-1">To Date</label>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.15)] rounded-[1px] text-xs text-white px-3 py-2 focus:border-[var(--color-gold-500)] focus:ring-0">
                </div>

                <div class="md:col-span-1 flex gap-2">
                    <button type="submit" class="w-full btn-gold text-center py-2 text-xs uppercase tracking-wider font-semibold">
                        Apply
                    </button>
                    <a href="{{ route('admin.payments.index') }}" class="btn-luxury text-center py-2 px-3 text-xs uppercase tracking-wider font-semibold">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Payments Ledger Table --}}
        <div class="card-luxury overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[rgba(212,160,23,0.1)] text-[0.55rem] uppercase tracking-[0.2em] text-[var(--color-gold-500)] font-semibold">
                            <th class="p-4">Reference</th>
                            <th class="p-4">Order</th>
                            <th class="p-4">Customer</th>
                            <th class="p-4">Provider</th>
                            <th class="p-4">Amount</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[rgba(212,160,23,0.06)] text-xs text-[var(--color-obsidian-300)]">
                        @forelse($payments as $payment)
                            <tr class="hover:bg-[rgba(212,160,23,0.02)] transition-colors">
                                <td class="p-4 font-mono select-all">
                                    <a href="{{ route('admin.payments.show', $payment->id) }}" class="text-[var(--color-gold-400)] hover:underline">
                                        {{ $payment->transaction_reference }}
                                    </a>
                                </td>
                                <td class="p-4">
                                    <a href="{{ route('admin.orders.show', $payment->order_id) }}" class="hover:text-white transition-colors">
                                        #{{ $payment->order->order_number }}
                                    </a>
                                </td>
                                <td class="p-4 font-light">
                                    <p class="text-white font-medium">{{ $payment->order->user->name ?? 'Guest User' }}</p>
                                    <p class="text-[0.65rem] text-[var(--color-obsidian-450)]">{{ $payment->order->user->email ?? '' }}</p>
                                </td>
                                <td class="p-4 uppercase tracking-wider text-[0.65rem] font-semibold">{{ $payment->provider }}</td>
                                <td class="p-4 font-semibold text-white">₹{{ number_format($payment->amount) }}</td>
                                <td class="p-4">
                                    <span class="text-[0.55rem] tracking-wider uppercase font-semibold border px-2 py-0.5 rounded-[1px]
                                        @if($payment->status === \App\Enums\PaymentStatus::Paid) border-emerald-900 bg-emerald-950/20 text-emerald-400
                                        @elseif($payment->status === \App\Enums\PaymentStatus::Refunded) border-zinc-700 bg-zinc-800/20 text-zinc-400
                                        @elseif($payment->status === \App\Enums\PaymentStatus::Failed) border-red-900/30 bg-red-950/15 text-red-500
                                        @else border-yellow-900/30 bg-yellow-950/15 text-yellow-500 @endif">
                                        {{ $payment->status->label() }}
                                    </span>
                                </td>
                                <td class="p-4 text-right font-light text-[var(--color-obsidian-400)]">
                                    {{ $payment->created_at->format('M d, Y h:i A') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center font-light text-[var(--color-obsidian-450)]">
                                    No records found matching filters.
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
