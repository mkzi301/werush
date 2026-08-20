@extends('layouts.admin')

@section('title', 'Customer Orders')
@section('heading', 'Orders')

@section('content')
    {{-- Header --}}
    <div class="mb-8">
        <p class="text-xs tracking-[0.2em] uppercase text-[var(--color-obsidian-500)]">
            Manage Luxury Client Orders
        </p>
        <p class="font-display text-3xl font-light mt-1 text-[var(--color-obsidian-100)]">
            Orders Dashboard
        </p>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="card-luxury p-5 flex flex-col justify-between">
            <span class="text-[0.6rem] tracking-[0.2em] uppercase text-[var(--color-obsidian-400)] font-semibold">Today's Orders</span>
            <span class="font-display text-2xl font-light text-white mt-2">{{ $statistics['today_count'] }}</span>
        </div>
        <div class="card-luxury p-5 flex flex-col justify-between">
            <span class="text-[0.6rem] tracking-[0.2em] uppercase text-[var(--color-gold-500)] font-semibold">Pending / Processing</span>
            <span class="font-display text-2xl font-light text-white mt-2">
                {{ $statistics['pending_count'] }} / {{ $statistics['processing_count'] }}
            </span>
        </div>
        <div class="card-luxury p-5 flex flex-col justify-between">
            <span class="text-[0.6rem] tracking-[0.2em] uppercase text-teal-400 font-semibold">Packed / Shipped</span>
            <span class="font-display text-2xl font-light text-white mt-2">
                {{ $statistics['packed_count'] }} / {{ $statistics['shipped_count'] }}
            </span>
        </div>
        <div class="card-luxury p-5 flex flex-col justify-between">
            <span class="text-[0.6rem] tracking-[0.2em] uppercase text-[var(--color-gold-400)] font-semibold">Total Revenue</span>
            <span class="font-display text-2xl font-light text-white mt-2">₹{{ number_format($statistics['total_revenue']) }}</span>
        </div>
        <div class="card-luxury p-5 flex flex-col justify-between">
            <span class="text-[0.6rem] tracking-[0.2em] uppercase text-emerald-400 font-semibold">Avg Order Value (AOV)</span>
            <span class="font-display text-2xl font-light text-white mt-2">₹{{ number_format($statistics['average_order_value']) }}</span>
        </div>
    </div>

    {{-- Search & Filters Card --}}
    <div class="card-luxury p-6 mb-6">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                {{-- Search query --}}
                <div class="md:col-span-2">
                    <label for="search" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">Search Query</label>
                    <input type="text" name="search" id="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search by Order #, Invoice #, Client Name, Email, Phone..." class="w-full bg-[var(--color-obsidian-950)] text-white border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2.5 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)]">
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">Status</label>
                    <div class="relative">
                        <select name="status" id="status" class="w-full bg-[var(--color-obsidian-950)] text-white border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2.5 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)] appearance-none cursor-pointer">
                            <option value="">All Statuses</option>
                            @foreach(\App\Enums\OrderStatus::cases() as $s)
                                <option value="{{ $s->value }}" {{ ($filters['status'] ?? '') === $s->value ? 'selected' : '' }}>{{ $s->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Payment Status --}}
                <div>
                    <label for="payment_status" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">Payment Status</label>
                    <div class="relative">
                        <select name="payment_status" id="payment_status" class="w-full bg-[var(--color-obsidian-950)] text-white border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2.5 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)] appearance-none cursor-pointer">
                            <option value="">All Payments</option>
                            @foreach(\App\Enums\PaymentStatus::cases() as $ps)
                                <option value="{{ $ps->value }}" {{ ($filters['payment_status'] ?? '') === $ps->value ? 'selected' : '' }}>{{ $ps->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                {{-- Date From --}}
                <div>
                    <label for="date_from" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">Date From</label>
                    <input type="date" name="date_from" id="date_from" value="{{ $filters['date_from'] ?? '' }}" class="w-full bg-[var(--color-obsidian-950)] text-white border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2.5 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)]">
                </div>

                {{-- Date To --}}
                <div>
                    <label for="date_to" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">Date To</label>
                    <input type="date" name="date_to" id="date_to" value="{{ $filters['date_to'] ?? '' }}" class="w-full bg-[var(--color-obsidian-950)] text-white border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2.5 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)]">
                </div>

                {{-- Sorting column --}}
                <div>
                    <label for="sort" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">Sort By</label>
                    <select name="sort" id="sort" class="w-full bg-[var(--color-obsidian-950)] text-white border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2.5 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)] appearance-none cursor-pointer">
                        <option value="created_at" {{ ($filters['sort'] ?? '') === 'created_at' ? 'selected' : '' }}>Date Placed</option>
                        <option value="total" {{ ($filters['sort'] ?? '') === 'total' ? 'selected' : '' }}>Grand Total</option>
                        <option value="order_number" {{ ($filters['sort'] ?? '') === 'order_number' ? 'selected' : '' }}>Order Number</option>
                    </select>
                </div>

                {{-- Sorting direction --}}
                <div>
                    <label for="direction" class="block text-[0.55rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">Direction</label>
                    <select name="direction" id="direction" class="w-full bg-[var(--color-obsidian-950)] text-white border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2.5 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)] appearance-none cursor-pointer">
                        <option value="desc" {{ ($filters['direction'] ?? '') === 'desc' ? 'selected' : '' }}>Descending</option>
                        <option value="asc" {{ ($filters['direction'] ?? '') === 'asc' ? 'selected' : '' }}>Ascending</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.orders.index') }}" class="btn-ghost text-[0.65rem] tracking-[0.15em] uppercase py-2 px-6">Clear</a>
                <button type="submit" class="btn-gold text-[0.65rem] tracking-[0.15em] uppercase py-2 px-6">Filter Dashboard</button>
            </div>
        </form>
    </div>

    {{-- Bulk Action & Orders Table Form --}}
    <form id="bulk-update-form" method="POST" action="{{ route('admin.orders.bulk_update') }}" class="space-y-4">
        @csrf

        {{-- Shopify-style Bulk actions controls --}}
        <div class="card-luxury p-4 flex flex-col md:flex-row justify-between items-center gap-4 bg-[rgba(212,160,23,0.02)] border border-[rgba(212,160,23,0.1)]">
            <div class="flex items-center gap-2 text-xs">
                <svg class="w-4 h-4 text-[var(--color-gold-500)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                <span class="font-medium text-white">Bulk Operations</span>
                <span class="text-[var(--color-obsidian-450)]">Select checkboxes below to run bulk status transition updates</span>
            </div>
            
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <select name="status" required class="bg-[var(--color-obsidian-950)] text-white border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)]">
                    <option value="">Select Status Target</option>
                    @foreach(\App\Enums\OrderStatus::cases() as $os)
                        <option value="{{ $os->value }}">{{ $os->label() }}</option>
                    @endforeach
                </select>

                <input type="text" name="internal_notes" placeholder="Bulk action internal notes..." class="bg-[var(--color-obsidian-950)] text-white border border-[rgba(212,160,23,0.2)] text-xs tracking-wide py-2 px-4 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)] flex-1 md:flex-initial">

                <button type="submit" class="btn-gold !py-2 !px-6 text-[0.65rem] tracking-[0.15em] uppercase font-semibold">
                    Apply Transitions
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="card-luxury overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs font-light text-left text-[var(--color-obsidian-300)]">
                    <thead class="bg-[var(--color-obsidian-900)] text-[var(--color-gold-400)] uppercase tracking-wider text-[0.65rem] border-b border-[rgba(212,160,23,0.15)]">
                        <tr>
                            <th scope="col" class="px-4 py-4 text-center" style="width: 40px;">
                                <input type="checkbox" id="select-all" class="cursor-pointer rounded-[1px] accent-[var(--color-gold-500)] bg-[var(--color-obsidian-950)] border-zinc-700">
                            </th>
                            <th scope="col" class="px-6 py-4">Order / Invoice Ref</th>
                            <th scope="col" class="px-6 py-4">Customer</th>
                            <th scope="col" class="px-6 py-4">Payment Method</th>
                            <th scope="col" class="px-6 py-4">Grand Total</th>
                            <th scope="col" class="px-6 py-4">Order Status</th>
                            <th scope="col" class="px-6 py-4">Payment Status</th>
                            <th scope="col" class="px-6 py-4">Date Placed</th>
                            <th scope="col" class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[rgba(212,160,23,0.08)]">
                        @forelse($orders as $order)
                            <tr class="hover:bg-[rgba(212,160,23,0.02)] transition-colors">
                                <td class="px-4 py-4 text-center">
                                    <input type="checkbox" name="order_ids[]" value="{{ $order->id }}" class="order-checkbox cursor-pointer rounded-[1px] accent-[var(--color-gold-500)] bg-[var(--color-obsidian-950)] border-zinc-700">
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-white">#{{ $order->order_number }}</div>
                                    @if($order->invoice_number)
                                        <div class="text-[0.65rem] text-[var(--color-gold-400)]">{{ $order->invoice_number }}</div>
                                    @else
                                        <div class="text-[0.65rem] text-[var(--color-obsidian-500)]">No Invoice</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[var(--color-obsidian-100)]">{{ $order->user->name }}</div>
                                    <div class="text-[0.65rem] text-[var(--color-obsidian-450)]">{{ $order->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 uppercase text-[0.65rem] tracking-wider">{{ $order->payment_method->label() }}</td>
                                <td class="px-6 py-4 font-semibold text-[var(--color-gold-400)]">₹{{ number_format((float) $order->total) }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-[1px] text-[0.55rem] font-bold uppercase tracking-wider
                                        @if($order->status === \App\Enums\OrderStatus::Pending) bg-yellow-950/40 text-yellow-500 border border-yellow-800/40
                                        @elseif($order->status === \App\Enums\OrderStatus::Paid) bg-emerald-950/40 text-emerald-400 border border-emerald-800/40
                                        @elseif($order->status === \App\Enums\OrderStatus::Processing) bg-indigo-950/40 text-indigo-400 border border-indigo-800/40
                                        @elseif($order->status === \App\Enums\OrderStatus::Packed) bg-teal-950/40 text-teal-400 border border-teal-800/40
                                        @elseif($order->status === \App\Enums\OrderStatus::Shipped) bg-purple-950/40 text-purple-400 border border-purple-800/40
                                        @elseif($order->status === \App\Enums\OrderStatus::Delivered) bg-green-950/40 text-green-400 border border-green-800/40
                                        @elseif($order->status === \App\Enums\OrderStatus::Cancelled) bg-red-950/40 text-red-500 border border-red-800/40
                                        @else bg-zinc-950/40 text-zinc-400 border border-zinc-800/40 @endif">
                                        {{ $order->status->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-[1px] text-[0.55rem] font-bold uppercase tracking-wider
                                        @if($order->payment_status === \App\Enums\PaymentStatus::Paid) bg-emerald-950/40 text-emerald-400 border border-emerald-800/40
                                        @elseif($order->payment_status === \App\Enums\PaymentStatus::Pending) bg-yellow-950/40 text-yellow-500 border border-yellow-800/40
                                        @elseif($order->payment_status === \App\Enums\PaymentStatus::Failed) bg-red-950/40 text-red-500 border border-red-800/40
                                        @else bg-zinc-950/40 text-zinc-400 border border-zinc-800/40 @endif">
                                        {{ $order->payment_status->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-[var(--color-obsidian-450)]">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-ghost !py-1 !px-2.5 text-[0.6rem] uppercase tracking-wider font-semibold">
                                        View details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center text-[var(--color-obsidian-450)]">
                                    No customer orders found matching system query filter criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination Links --}}
            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-[rgba(212,160,23,0.1)] bg-[var(--color-obsidian-900)]">
                    {{ $orders->appends($filters)->links() }}
                </div>
            @endif
        </div>
    </form>

    {{-- Table select all checkbox logic --}}
    @push('scripts')
    <script>
        document.getElementById('select-all').addEventListener('change', function(e) {
            const checkboxes = document.querySelectorAll('.order-checkbox');
            checkboxes.forEach(cb => cb.checked = e.target.checked);
        });
    </script>
    @endpush
@endsection
