@extends('layouts.admin')

@section('title', 'Stock Movements')
@section('heading', 'Stock Movements')

@section('content')
<div class="min-h-screen bg-[var(--color-obsidian-900)] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-8">
        
        <div class="flex items-center justify-between border-b border-[rgba(212,160,23,0.15)] pb-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-light text-[var(--color-gold-400)] uppercase tracking-wider">
                    Inventory Audit Movement Log
                </h1>
                <p class="text-xs text-zinc-400 mt-1">Complete historical record of every stock movement, reservation, purchase, and manual adjustment.</p>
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
                            <th class="py-3 px-3">Date & Time</th>
                            <th class="py-3 px-3">Fragrance Variant</th>
                            <th class="py-3 px-3">Movement Type</th>
                            <th class="py-3 px-3">Previous</th>
                            <th class="py-3 px-3">Change</th>
                            <th class="py-3 px-3">New Stock</th>
                            <th class="py-3 px-3">Admin / Context</th>
                            <th class="py-3 px-3">Reason</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @forelse ($movements as $m)
                            <tr class="hover:bg-zinc-900/50">
                                <td class="py-3 px-3 text-zinc-500 whitespace-nowrap">{{ $m->created_at->format('Y-m-d H:i:s') }}</td>
                                <td class="py-3 px-3 font-medium text-zinc-200">
                                    {{ $m->variant->product->name ?? 'Deleted Product' }} ({{ $m->variant->name ?? '' }})
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2.5 py-0.5 text-[9px] uppercase tracking-wider rounded border border-zinc-700 bg-zinc-800 text-zinc-300">
                                        {{ $m->movement_type->value ?? $m->movement_type }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-zinc-400">{{ $m->previous_stock }}</td>
                                <td class="py-3 px-3 font-bold {{ $m->quantity_changed >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                    {{ $m->quantity_changed >= 0 ? '+'.$m->quantity_changed : $m->quantity_changed }}
                                </td>
                                <td class="py-3 px-3 text-zinc-200">{{ $m->new_stock }}</td>
                                <td class="py-3 px-3 text-zinc-400">
                                    @if ($m->adminUser)
                                        <span class="text-[var(--color-gold-400)]">{{ $m->adminUser->name }}</span>
                                    @elseif ($m->order)
                                        <span class="text-zinc-300">Order #{{ $m->order->order_number }}</span>
                                    @else
                                        <span class="text-zinc-500">System</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-zinc-400 max-w-sm">{{ $m->reason }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="py-6 text-center text-zinc-500">No inventory movements recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
