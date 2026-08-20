@extends('layouts.admin')

@section('title', 'Dashboard Analytics')
@section('heading', 'Dashboard Overview')

@section('content')

    {{-- ============================================================
         Welcome Back Header
    ============================================================ --}}
    <div class="mb-8 card-luxury p-6 sm:p-8 bg-gradient-to-r from-[var(--color-obsidian-900)] via-[var(--color-obsidian-950)] to-[var(--color-obsidian-900)] border border-[rgba(212,160,23,0.2)] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <span class="text-[0.6rem] tracking-[0.3em] uppercase text-[var(--color-gold-500)] font-semibold block mb-1">
                Boutique Management Concierge
            </span>
            <h1 class="font-display text-2xl sm:text-3xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase">
                Welcome back, <span class="text-gold-gradient font-normal">{{ auth()->user()->name }}</span>
            </h1>
            <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
                Monitor boutique metrics, sales performance details, catalog inventory, and recent customer orders.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.products.create') }}" class="btn-gold !py-2 !px-5 text-[0.65rem] uppercase tracking-wider font-semibold">
                + New Product
            </a>
        </div>
    </div>

    {{-- ============================================================
         Stats Grid
    ============================================================ --}}
    {{-- ============================================================
         Stats Grid
    ============================================================ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">

        {{-- Total Products --}}
        <div id="stat-total-products" class="card-luxury p-5 sm:p-6 min-w-0 transition-all duration-300 hover:border-[var(--color-gold-500)]/30">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[0.6rem] tracking-[0.3em] uppercase font-semibold mb-2 text-[var(--color-gold-600)] truncate">Total Products</p>
                    <p class="font-display text-2xl sm:text-3xl font-light text-[var(--color-gold-300)]">
                        {{ number_format($stats['total_products']) }}
                    </p>
                    <p class="text-[0.65rem] tracking-wider mt-2 text-zinc-500 truncate">
                        {{ $stats['active_products'] }} active catalog items
                    </p>
                </div>
                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-[rgba(212,160,23,0.1)]">
                    <svg class="w-5 h-5 text-[var(--color-gold-500)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 1-6.23-.693L4.2 13.9m15.6 1.4-1.57-.394M4.2 13.9 2.63 14.3m15.6 1.4-.393 1.57m-15.207-1.57.393 1.57"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Orders --}}
        <div id="stat-total-orders" class="card-luxury p-5 sm:p-6 min-w-0 transition-all duration-300 hover:border-[var(--color-gold-500)]/30">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[0.6rem] tracking-[0.3em] uppercase font-semibold mb-2 text-[var(--color-gold-600)] truncate">Total Orders</p>
                    <p class="font-display text-2xl sm:text-3xl font-light text-[var(--color-gold-300)]">
                        {{ number_format($stats['total_orders']) }}
                    </p>
                    <p class="text-[0.65rem] tracking-wider mt-2 text-zinc-500 truncate">
                        {{ $stats['total_customers'] }} customer accounts
                    </p>
                </div>
                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-[rgba(212,160,23,0.1)]">
                    <svg class="w-5 h-5 text-[var(--color-gold-500)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Revenue --}}
        <div id="stat-total-revenue" class="card-luxury p-5 sm:p-6 min-w-0 transition-all duration-300 hover:border-[var(--color-gold-500)]/30">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[0.6rem] tracking-[0.3em] uppercase font-semibold mb-2 text-[var(--color-gold-600)] truncate">Boutique Revenue</p>
                    <p class="font-display text-2xl sm:text-3xl font-light text-[var(--color-gold-300)]">
                        ₹{{ number_format($stats['total_revenue']) }}
                    </p>
                    <p class="text-[0.65rem] tracking-wider mt-2 text-zinc-500 truncate">
                        Excluding refunds/cancellations
                    </p>
                </div>
                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-[rgba(212,160,23,0.1)]">
                    <svg class="w-5 h-5 text-[var(--color-gold-500)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M12 6v12m-3-2.818.879.559c.756.48 1.76.48 2.518 0l.879-.56C14.75 14.382 14.75 13 13.5 12.5l-3-1c-1.25-.5-1.25-1.882 0-2.382l.879-.559c.756-.48 1.76-.48 2.518 0l.879.56M12 3v3m0 12v3"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Low Stock Stats --}}
        <div id="stat-low-stock" class="card-luxury p-5 sm:p-6 min-w-0 transition-all duration-300 hover:border-red-500/40">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[0.6rem] tracking-[0.3em] uppercase font-semibold mb-2 text-[var(--color-gold-600)] truncate">Low Stock Alerts</p>
                    <p class="font-display text-2xl sm:text-3xl font-light text-red-400">
                        {{ $stats['low_stock'] }}
                    </p>
                    <p class="text-[0.65rem] tracking-wider mt-2 text-zinc-500 truncate">
                        Low volume items
                    </p>
                </div>
                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-red-950/20 border border-red-900/40">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- ============================================================
         Chart.js Visualization Graphs
    ================================================================ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">
        {{-- Revenue Trends --}}
        <div class="card-luxury p-6">
            <h3 class="text-[0.6rem] tracking-[0.25em] uppercase font-semibold text-[var(--color-gold-600)] mb-4">Monthly Revenue Details</h3>
            <div class="relative h-72">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        {{-- Order Volume Trends --}}
        <div class="card-luxury p-6">
            <h3 class="text-[0.6rem] tracking-[0.25em] uppercase font-semibold text-[var(--color-gold-600)] mb-4">Monthly Order Volumes</h3>
            <div class="relative h-72">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
    </div>

    {{-- ============================================================
         List Tables Grid
    ================================================================ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
        
        {{-- Left side panels: Recent Orders (col-span-2) --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Recent Orders --}}
            <div class="card-luxury p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-[0.6rem] tracking-[0.25em] uppercase font-semibold text-[var(--color-gold-600)]">Recent Boutique Orders</h3>
                    <a href="{{ route('admin.orders.index') }}" class="text-[10px] tracking-wider uppercase text-zinc-400 hover:text-[var(--color-gold-400)] transition-colors">All Orders &rarr;</a>
                </div>
                
                @if($recentOrders->isEmpty())
                    <p class="text-xs text-zinc-500 py-4">No recent orders logged.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[480px] text-left text-xs font-light">
                            <thead>
                                <tr class="border-b border-zinc-800 text-[10px] uppercase tracking-wider text-zinc-500">
                                    <th class="py-2.5">ID</th>
                                    <th class="py-2.5">Client</th>
                                    <th class="py-2.5">Total</th>
                                    <th class="py-2.5">Status</th>
                                    <th class="py-2.5">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr class="border-b border-zinc-800/40 hover:bg-zinc-900/35 transition-colors">
                                        <td class="py-3 font-semibold text-[var(--color-gold-400)]">#{{ $order->id }}</td>
                                        <td class="py-3">{{ $order->user->name ?? 'Guest Client' }}</td>
                                        <td class="py-3">₹{{ number_format($order->total) }}</td>
                                        <td class="py-3">
                                            <span class="px-2 py-0.5 text-[10px] uppercase font-semibold tracking-wider rounded-[2px]
                                                @if($order->status->value === 'paid') bg-green-950/40 text-green-400 border border-green-500/20
                                                @elseif($order->status->value === 'pending') bg-yellow-950/40 text-yellow-400 border border-yellow-500/20
                                                @elseif($order->status->value === 'cancelled') bg-red-950/40 text-red-400 border border-red-500/20
                                                @else bg-zinc-900 text-zinc-400 @endif">
                                                {{ $order->status->value }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-zinc-500">{{ $order->created_at->format('d M, H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Top Products --}}
            <div class="card-luxury p-5 sm:p-6">
                <h3 class="text-[0.6rem] tracking-[0.25em] uppercase font-semibold text-[var(--color-gold-600)] mb-4">Top Selling Fragrances</h3>
                @if($topSelling->isEmpty())
                    <p class="text-xs text-zinc-500 py-4">No transactions processed yet.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[480px] text-left text-xs font-light">
                            <thead>
                                <tr class="border-b border-zinc-800 text-[10px] uppercase tracking-wider text-zinc-500">
                                    <th class="py-2.5">Name</th>
                                    <th class="py-2.5 text-right">Units Sold</th>
                                    <th class="py-2.5 text-right">Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topSelling as $prod)
                                    <tr class="border-b border-zinc-800/40 hover:bg-zinc-900/35 transition-colors">
                                        <td class="py-3 text-zinc-300 font-medium">{{ $prod->product_name }}</td>
                                        <td class="py-3 text-right font-semibold text-[var(--color-gold-400)]">{{ $prod->total_qty }}</td>
                                        <td class="py-3 text-right font-medium">₹{{ number_format($prod->total_revenue) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>

        {{-- Right side panel: Low Stock list & Quick Actions --}}
        <div class="space-y-6">
            
            {{-- Low Stock Items list --}}
            <div class="card-luxury p-6">
                <h3 class="text-[0.6rem] tracking-[0.25em] uppercase font-semibold text-red-400 mb-4">Low Stock Details</h3>
                @if($lowStockProducts->isEmpty())
                    <p class="text-xs text-zinc-500 py-4">All inventories are fully stocked.</p>
                @else
                    <div class="space-y-4">
                        @foreach($lowStockProducts as $prod)
                            <div class="flex items-center justify-between border-b border-zinc-800/40 pb-3 last:border-0 last:pb-0">
                                <div>
                                    <span class="text-[9px] uppercase tracking-wider text-[var(--color-gold-600)]">{{ $prod->brand->name ?? 'House Exclusive' }}</span>
                                    <h4 class="text-xs text-zinc-300 font-medium">{{ $prod->name }}</h4>
                                </div>
                                <span class="px-2 py-0.5 bg-red-950/50 text-red-400 border border-red-500/20 text-[10px] font-semibold tracking-wider rounded-[2px]">
                                    {{ $prod->stock }} Left
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Quick Actions --}}
            <div class="card-luxury p-6">
                <h3 class="text-[0.6rem] tracking-[0.3em] uppercase font-semibold mb-6 text-[var(--color-gold-600)]">Concierge Actions</h3>
                <div class="grid grid-cols-1 gap-2.5">
                    <a href="{{ route('admin.products.create') }}" id="btn-add-product" class="btn-gold text-center block text-xs py-2.5">
                        + Add Product
                    </a>
                    <a href="{{ route('admin.categories.create') }}" id="btn-add-category" class="btn-ghost text-center block text-xs py-2.5">
                        + Add Category
                    </a>
                    <a href="{{ route('admin.brands.create') }}" id="btn-add-brand" class="btn-ghost text-center block text-xs py-2.5">
                        + Add Brand
                    </a>
                </div>
            </div>

        </div>

    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        const ctxOrders = document.getElementById('ordersChart').getContext('2d');

        const labels = @js($chartLabels);
        const revenueData = @js($chartRevenue);
        const ordersData = @js($chartOrders);

        // 1. Revenue Line Chart
        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Revenue (INR)',
                    data: revenueData,
                    borderColor: '#d4a017',
                    backgroundColor: 'rgba(212, 160, 23, 0.05)',
                    borderWidth: 1.5,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255,255,255,0.03)' },
                        ticks: { color: '#888', font: { size: 9 } }
                    },
                    y: {
                        grid: { color: 'rgba(255,255,255,0.03)' },
                        ticks: {
                            color: '#888',
                            font: { size: 9 },
                            callback: function(val) { return '₹' + val.toLocaleString(); }
                        }
                    }
                }
            }
        });

        // 2. Orders Bar Chart
        new Chart(ctxOrders, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Order Volume',
                    data: ordersData,
                    backgroundColor: 'rgba(212, 160, 23, 0.45)',
                    borderColor: '#d4a017',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#888', font: { size: 9 } }
                    },
                    y: {
                        grid: { color: 'rgba(255,255,255,0.03)' },
                        ticks: { color: '#888', font: { size: 9 }, stepSize: 5 }
                    }
                }
            }
        });
    });
</script>
@endpush
