@extends('layouts.admin')

@section('title', 'Customer Orders')
@section('heading', 'Orders')

@section('content')
    <div class="mb-8">
        <p class="text-xs tracking-[0.2em] uppercase text-[var(--color-obsidian-500)]">
            Manage Luxury Client Orders
        </p>
        <p class="font-display text-3xl font-light mt-1 text-[var(--color-obsidian-100)]">
            Fragrance Orders List
        </p>
    </div>

    <div class="card-luxury overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-xs font-light text-left text-[var(--color-obsidian-300)]">
                <thead class="bg-[var(--color-obsidian-900)] text-[var(--color-gold-400)] uppercase tracking-wider text-[0.65rem] border-b border-[rgba(212,160,23,0.15)]">
                    <tr>
                        <th scope="col" class="px-6 py-4">Order Ref</th>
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
                            <td class="px-6 py-4 font-semibold text-white">#{{ $order->order_number }}</td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-[var(--color-obsidian-100)]">{{ $order->user->name }}</div>
                                <div class="text-[0.65rem] text-[var(--color-obsidian-450)]">{{ $order->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 uppercase text-[0.65rem] tracking-wider">{{ $order->payment_method->label() }}</td>
                            <td class="px-6 py-4 font-semibold text-[var(--color-gold-400)]">₹{{ number_format($order->total) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded-[1px] text-[0.55rem] font-bold uppercase bg-[rgba(212,160,23,0.06)] border border-[rgba(212,160,23,0.15)] text-[var(--color-gold-500)]">
                                    {{ $order->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded-[1px] text-[0.55rem] font-bold uppercase bg-[rgba(212,160,23,0.06)] border border-[rgba(212,160,23,0.15)] text-[var(--color-gold-500)]">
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
                            <td colspan="8" class="px-6 py-12 text-center text-[var(--color-obsidian-450)]">
                                No orders found in system database records.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
