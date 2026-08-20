@extends('layouts.admin')

@section('title', 'Inventory Management')
@section('heading', 'Inventory Management')

@section('content')
<div class="min-h-screen bg-[var(--color-obsidian-900)] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-8">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-6 border-b border-[rgba(212,160,23,0.15)]">
            <div>
                <h1 class="text-2xl sm:text-3xl font-light text-[var(--color-gold-400)] uppercase tracking-wider">
                    Inventory Control Center
                </h1>
                <p class="text-xs text-zinc-400 mt-1">Real-time stock tracking, reservations, and movement audit history.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.inventory.adjust') }}" class="btn-gold-sm flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Adjust Stock</span>
                </a>
                <a href="{{ route('admin.inventory.movements') }}" class="px-4 py-2 border border-[rgba(212,160,23,0.3)] text-zinc-300 hover:text-[var(--color-gold-400)] text-xs uppercase tracking-wider rounded transition">
                    Audit Log
                </a>
                <a href="{{ route('admin.inventory.reservations') }}" class="px-4 py-2 border border-[rgba(212,160,23,0.3)] text-zinc-300 hover:text-[var(--color-gold-400)] text-xs uppercase tracking-wider rounded transition">
                    Reservations
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="p-4 bg-emerald-950/60 border border-emerald-500/40 rounded text-emerald-300 text-xs tracking-wider">
                {{ session('success') }}
            </div>
        @endif

        <!-- Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="card-luxury p-5 border-l-2 border-[var(--color-gold-500)]">
                <p class="text-xs text-zinc-400 uppercase tracking-widest">Total Inventory</p>
                <p class="text-2xl font-light text-[var(--color-gold-400)] mt-2">{{ number_format($totalInventory) }}</p>
                <span class="text-[10px] text-zinc-500">Units in warehouse</span>
            </div>
            <div class="card-luxury p-5 border-l-2 border-amber-500">
                <p class="text-xs text-zinc-400 uppercase tracking-widest">Reserved Stock</p>
                <p class="text-2xl font-light text-amber-400 mt-2">{{ number_format($reservedUnits) }}</p>
                <span class="text-[10px] text-zinc-500">Active checkout holds</span>
            </div>
            <div class="card-luxury p-5 border-l-2 border-yellow-500">
                <p class="text-xs text-zinc-400 uppercase tracking-widest">Low Stock Alerts</p>
                <p class="text-2xl font-light text-yellow-400 mt-2">{{ $lowStockVariants->count() }}</p>
                <span class="text-[10px] text-zinc-500">Below threshold</span>
            </div>
            <div class="card-luxury p-5 border-l-2 border-red-500">
                <p class="text-xs text-zinc-400 uppercase tracking-widest">Out of Stock</p>
                <p class="text-2xl font-light text-red-400 mt-2">{{ $outOfStockVariants->count() }}</p>
                <span class="text-[10px] text-zinc-500">Immediate action needed</span>
            </div>
            <div class="card-luxury p-5 border-l-2 border-blue-500">
                <p class="text-xs text-zinc-400 uppercase tracking-widest">Today's Changes</p>
                <p class="text-2xl font-light text-blue-400 mt-2">{{ $todayStockChanges >= 0 ? '+'.$todayStockChanges : $todayStockChanges }}</p>
                <span class="text-[10px] text-zinc-500">Net movement</span>
            </div>
        </div>

        <!-- Stock Alert Panels -->
        @if ($outOfStockVariants->isNotEmpty() || $lowStockVariants->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @if ($outOfStockVariants->isNotEmpty())
                    <div class="card-luxury p-6 border border-red-500/30">
                        <h3 class="text-sm font-medium text-red-400 uppercase tracking-wider mb-4 flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                            <span>Out of Stock Fragrances ({{ $outOfStockVariants->count() }})</span>
                        </h3>
                        <div class="space-y-3">
                            @foreach ($outOfStockVariants as $v)
                                <div class="flex justify-between items-center text-xs py-2 border-b border-zinc-800">
                                    <div>
                                        <p class="text-zinc-200 font-medium">{{ $v->product->name }} ({{ $v->name }})</p>
                                        <p class="text-[10px] text-zinc-500">SKU: {{ $v->sku }}</p>
                                    </div>
                                    <a href="{{ route('admin.inventory.adjust') }}?variant_id={{ $v->id }}" class="text-[10px] text-[var(--color-gold-400)] underline uppercase">Restock</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($lowStockVariants->isNotEmpty())
                    <div class="card-luxury p-6 border border-yellow-500/30">
                        <h3 class="text-sm font-medium text-yellow-400 uppercase tracking-wider mb-4 flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                            <span>Low Stock Alerts ({{ $lowStockVariants->count() }})</span>
                        </h3>
                        <div class="space-y-3">
                            @foreach ($lowStockVariants as $v)
                                <div class="flex justify-between items-center text-xs py-2 border-b border-zinc-800">
                                    <div>
                                        <p class="text-zinc-200 font-medium">{{ $v->product->name }} ({{ $v->name }})</p>
                                        <p class="text-[10px] text-zinc-500">Available: {{ $v->available_stock }} | Reserved: {{ $v->reserved_quantity }}</p>
                                    </div>
                                    <a href="{{ route('admin.inventory.adjust') }}?variant_id={{ $v->id }}" class="text-[10px] text-[var(--color-gold-400)] underline uppercase">Adjust</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- Recent Movements Table -->
        <div class="card-luxury p-6">
            <h3 class="text-sm font-light text-[var(--color-gold-400)] uppercase tracking-wider mb-4">
                Recent Inventory Audit Logs
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-zinc-300">
                    <thead class="text-[10px] uppercase tracking-wider text-zinc-500 border-b border-zinc-800">
                        <tr>
                            <th class="py-3 px-2">Time</th>
                            <th class="py-3 px-2">Fragrance Variant</th>
                            <th class="py-3 px-2">Type</th>
                            <th class="py-3 px-2">Prev</th>
                            <th class="py-3 px-2">Change</th>
                            <th class="py-3 px-2">New</th>
                            <th class="py-3 px-2">Reason</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @forelse ($recentMovements as $m)
                            <tr class="hover:bg-zinc-900/50">
                                <td class="py-3 px-2 text-zinc-500 whitespace-nowrap">{{ $m->created_at->format('M d, H:i') }}</td>
                                <td class="py-3 px-2 text-zinc-200 font-medium">{{ $m->variant->product->name ?? 'N/A' }} ({{ $m->variant->name ?? '' }})</td>
                                <td class="py-3 px-2">
                                    <span class="px-2 py-0.5 text-[9px] uppercase tracking-wider rounded border border-zinc-700 bg-zinc-800 text-zinc-300">
                                        {{ $m->movement_type->value ?? $m->movement_type }}
                                    </span>
                                </td>
                                <td class="py-3 px-2 text-zinc-400">{{ $m->previous_stock }}</td>
                                <td class="py-3 px-2 font-semibold {{ $m->quantity_changed >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                    {{ $m->quantity_changed >= 0 ? '+'.$m->quantity_changed : $m->quantity_changed }}
                                </td>
                                <td class="py-3 px-2 text-zinc-200">{{ $m->new_stock }}</td>
                                <td class="py-3 px-2 text-zinc-400 max-w-xs truncate">{{ $m->reason }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-4 text-center text-zinc-500">No recent movement records.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
