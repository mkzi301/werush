@extends('layouts.admin')

@section('title', 'Stock Reservations')
@section('heading', 'Stock Reservations')

@section('content')
<div class="min-h-screen bg-[var(--color-obsidian-900)] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-8">
        
        <div class="flex items-center justify-between border-b border-[rgba(212,160,23,0.15)] pb-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-light text-[var(--color-gold-400)] uppercase tracking-wider">
                    Checkout Stock Reservations
                </h1>
                <p class="text-xs text-zinc-400 mt-1">Live tracking of 15-minute temporary checkout holds across guests and logged-in customers.</p>
            </div>
            <a href="{{ route('admin.inventory.index') }}" class="text-xs text-zinc-400 hover:text-[var(--color-gold-400)] uppercase tracking-wider underline">
                &larr; Back to Inventory
            </a>
        </div>

        <div class="card-luxury p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-zinc-300">
                    <thead class="text-[10px] uppercase tracking-wider text-zinc-500 border-b border-zinc-800">
                        <tr>
                            <th class="py-3 px-3">Reservation ID</th>
                            <th class="py-3 px-3">User / Session</th>
                            <th class="py-3 px-3">Fragrance Variant</th>
                            <th class="py-3 px-3">Quantity</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3">Expires At</th>
                            <th class="py-3 px-3">Order Ref</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @forelse ($reservations as $r)
                            <tr class="hover:bg-zinc-900/50">
                                <td class="py-3 px-3 text-zinc-400 font-mono">#{{ $r->id }}</td>
                                <td class="py-3 px-3">
                                    @if ($r->user)
                                        <span class="text-zinc-200 font-medium">{{ $r->user->name }}</span>
                                    @else
                                        <span class="text-zinc-500 text-[10px] font-mono">Guest ({{ Str::limit($r->session_id, 12) }})</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 font-medium text-zinc-200">
                                    {{ $r->variant->product->name ?? 'Deleted' }} ({{ $r->variant->name ?? '' }})
                                </td>
                                <td class="py-3 px-3 font-semibold text-[var(--color-gold-400)]">{{ $r->quantity }}</td>
                                <td class="py-3 px-3">
                                    @php
                                        $statusVal = $r->status->value ?? $r->status;
                                        $badgeClass = match($statusVal) {
                                            'active'    => 'bg-amber-950/60 border-amber-500/40 text-amber-400',
                                            'completed' => 'bg-emerald-950/60 border-emerald-500/40 text-emerald-400',
                                            'expired'   => 'bg-zinc-800 border-zinc-700 text-zinc-400',
                                            'cancelled' => 'bg-red-950/60 border-red-500/40 text-red-400',
                                            default     => 'bg-zinc-800 border-zinc-700 text-zinc-300',
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 text-[9px] uppercase tracking-wider rounded border {{ $badgeClass }}">
                                        {{ $statusVal }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-zinc-400 whitespace-nowrap">{{ $r->expires_at->format('H:i:s (M d)') }}</td>
                                <td class="py-3 px-3 text-zinc-400">
                                    @if ($r->order)
                                        <span class="text-[var(--color-gold-400)] font-medium">#{{ $r->order->order_number }}</span>
                                    @else
                                        <span class="text-zinc-600">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-6 text-center text-zinc-500">No stock reservations found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
