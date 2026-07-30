@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')

    {{-- ============================================================
         Welcome
    ============================================================ --}}
    <div class="mb-8">
        <p class="text-xs tracking-[0.2em] uppercase" style="color: var(--color-obsidian-500);">
            Welcome back, <span style="color: var(--color-gold-400);">{{ auth()->user()->name }}</span>
        </p>
        <p class="font-display text-3xl font-light mt-1" style="color: var(--color-obsidian-100);">
            Overview
        </p>
    </div>

    {{-- ============================================================
         Stats Grid
    ============================================================ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-10">

        {{-- Total Products --}}
        <div id="stat-total-products" class="card-luxury p-6">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[0.6rem] tracking-[0.3em] uppercase font-semibold mb-2"
                       style="color: var(--color-gold-600);">Total Products</p>
                    <p class="font-display text-4xl font-light" style="color: var(--color-gold-300);">
                        {{ number_format($stats['total_products']) }}
                    </p>
                    <p class="text-[0.65rem] tracking-wider mt-2" style="color: var(--color-obsidian-400);">
                        {{ $stats['active_products'] }} active
                    </p>
                </div>
                <div class="w-10 h-10 rounded-full flex items-center justify-center mt-1"
                     style="background: rgba(212,160,23,0.1);">
                    <svg class="w-5 h-5" style="color: var(--color-gold-500);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 1-6.23-.693L4.2 13.9m15.6 1.4-1.57-.394M4.2 13.9 2.63 14.3m15.6 1.4-.393 1.57m-15.207-1.57.393 1.57"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Categories --}}
        <div id="stat-total-categories" class="card-luxury p-6">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[0.6rem] tracking-[0.3em] uppercase font-semibold mb-2"
                       style="color: var(--color-gold-600);">Categories</p>
                    <p class="font-display text-4xl font-light" style="color: var(--color-gold-300);">
                        {{ number_format($stats['total_categories']) }}
                    </p>
                    <p class="text-[0.65rem] tracking-wider mt-2" style="color: var(--color-obsidian-400);">
                        Fragrance families
                    </p>
                </div>
                <div class="w-10 h-10 rounded-full flex items-center justify-center mt-1"
                     style="background: rgba(212,160,23,0.1);">
                    <svg class="w-5 h-5" style="color: var(--color-gold-500);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Brands --}}
        <div id="stat-total-brands" class="card-luxury p-6">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[0.6rem] tracking-[0.3em] uppercase font-semibold mb-2"
                       style="color: var(--color-gold-600);">Brands</p>
                    <p class="font-display text-4xl font-light" style="color: var(--color-gold-300);">
                        {{ number_format($stats['total_brands']) }}
                    </p>
                    <p class="text-[0.65rem] tracking-wider mt-2" style="color: var(--color-obsidian-400);">
                        Curated houses
                    </p>
                </div>
                <div class="w-10 h-10 rounded-full flex items-center justify-center mt-1"
                     style="background: rgba(212,160,23,0.1);">
                    <svg class="w-5 h-5" style="color: var(--color-gold-500);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Orders --}}
        <div id="stat-total-orders" class="card-luxury p-6">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[0.6rem] tracking-[0.3em] uppercase font-semibold mb-2"
                       style="color: var(--color-gold-600);">Total Orders</p>
                    <p class="font-display text-4xl font-light" style="color: var(--color-gold-300);">
                        {{ number_format($stats['total_orders']) }}
                    </p>
                    <p class="text-[0.65rem] tracking-wider mt-2" style="color: var(--color-obsidian-400);">
                        {{ $stats['total_customers'] }} customers
                    </p>
                </div>
                <div class="w-10 h-10 rounded-full flex items-center justify-center mt-1"
                     style="background: rgba(212,160,23,0.1);">
                    <svg class="w-5 h-5" style="color: var(--color-gold-500);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         Low Stock Alert
    ============================================================ --}}
    @if ($stats['low_stock'] > 0)
        <div id="alert-low-stock" class="card-luxury p-5 border-l-2 mb-8" style="border-left-color: var(--color-gold-500);">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" style="color: var(--color-gold-400);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                </svg>
                <div>
                    <p class="text-xs font-semibold tracking-wider" style="color: var(--color-gold-400);">
                        Low Stock Alert
                    </p>
                    <p class="text-xs tracking-wide mt-0.5" style="color: var(--color-obsidian-400);">
                        {{ $stats['low_stock'] }} {{ \Illuminate\Support\Str::plural('product', $stats['low_stock']) }} running low on stock.
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- ============================================================
         Quick Actions
    ============================================================ --}}
    <div class="card-luxury p-6">
        <h2 class="text-[0.6rem] tracking-[0.3em] uppercase font-semibold mb-6"
            style="color: var(--color-gold-600);">Quick Actions</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.products.create') }}" id="btn-add-product" class="btn-gold">
                + Add Product
            </a>
            <a href="{{ route('admin.categories.create') }}" id="btn-add-category" class="btn-ghost">
                + Add Category
            </a>
            <a href="{{ route('admin.brands.create') }}" id="btn-add-brand" class="btn-ghost">
                + Add Brand
            </a>
        </div>
    </div>

@endsection
