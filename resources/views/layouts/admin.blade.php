<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('images/werush-favicon.png') }}">

    <title>@yield('title', 'Admin') — WeRush</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="min-h-screen" style="background-color: var(--color-obsidian-950);">

<div class="flex min-h-screen" x-data="{ sidebarOpen: false }">

    {{-- ================================================================
         Sidebar (Collapsible Drawer)
    ================================================================ --}}
    <aside class="-translate-x-full fixed top-0 left-0 h-full w-64 flex flex-col z-50 transition-transform duration-300 shadow-2xl"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           :style="sidebarOpen ? 'transform: translateX(0) !important; background-color: var(--color-obsidian-900); border-right: 1px solid rgba(212,160,23,0.15);' : 'transform: translateX(-100%) !important; background-color: var(--color-obsidian-900); border-right: 1px solid rgba(212,160,23,0.15);'"
           x-cloak>

        {{-- Logo --}}
        <div class="flex items-center justify-center gap-2 md:gap-3.5 h-20 px-6"
             style="border-bottom: 1px solid rgba(212,160,23,0.12);">
            <img src="{{ asset('images/werush-logo.png') }}" alt="WeRush Logo" style="height: 32px !important; max-height: 32px !important; width: auto !important;" class="object-contain shrink-0" />
            <div class="flex flex-col leading-none">
                <span class="font-display text-lg md:text-xl font-light tracking-[0.2em] md:tracking-[0.25em] text-gold-gradient uppercase">WeRush</span>
                <span class="text-[0.4rem] md:text-[0.45rem] tracking-[0.35em] md:tracking-[0.4em] uppercase font-medium mt-0.5" style="color: var(--color-gold-700);">Admin Panel</span>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               id="nav-dashboard"
               class="flex items-center gap-3 px-3 py-2.5 rounded-[2px] text-xs tracking-[0.15em] uppercase font-medium transition-all duration-200 group
                      {{ request()->routeIs('admin.dashboard') ? 'text-gold bg-[rgba(212,160,23,0.1)] border border-[rgba(212,160,23,0.2)]' : 'text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] hover:bg-[rgba(212,160,23,0.05)]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25zM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25z"/>
                </svg>
                Dashboard
            </a>

            {{-- Products Group --}}
            <div class="pt-4 pb-1">
                <p class="px-3 text-[0.55rem] tracking-[0.3em] uppercase font-semibold" style="color: var(--color-gold-700);">Catalogue</p>
            </div>

            <a href="{{ route('admin.products.index') }}"
               id="nav-products"
               class="flex items-center gap-3 px-3 py-2.5 rounded-[2px] text-xs tracking-[0.15em] uppercase font-medium transition-all duration-200
                      {{ request()->routeIs('admin.products.*') ? 'text-gold bg-[rgba(212,160,23,0.1)] border border-[rgba(212,160,23,0.2)]' : 'text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] hover:bg-[rgba(212,160,23,0.05)]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 1-6.23-.693L4.2 13.9m15.6 1.4-1.57-.394M4.2 13.9 2.63 14.3m15.6 1.4-.393 1.57m-15.207-1.57.393 1.57"/>
                </svg>
                Products
            </a>

            <a href="{{ route('admin.categories.index') }}"
               id="nav-categories"
               class="flex items-center gap-3 px-3 py-2.5 rounded-[2px] text-xs tracking-[0.15em] uppercase font-medium transition-all duration-200
                      {{ request()->routeIs('admin.categories.*') ? 'text-gold bg-[rgba(212,160,23,0.1)] border border-[rgba(212,160,23,0.2)]' : 'text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] hover:bg-[rgba(212,160,23,0.05)]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75z"/>
                </svg>
                Categories
            </a>

            <a href="{{ route('admin.brands.index') }}"
               id="nav-brands"
               class="flex items-center gap-3 px-3 py-2.5 rounded-[2px] text-xs tracking-[0.15em] uppercase font-medium transition-all duration-200
                      {{ request()->routeIs('admin.brands.*') ? 'text-gold bg-[rgba(212,160,23,0.1)] border border-[rgba(212,160,23,0.2)]' : 'text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] hover:bg-[rgba(212,160,23,0.05)]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3z"/>
                </svg>
                Brands
            </a>

            {{-- Orders Group --}}
            <div class="pt-4 pb-1">
                <p class="px-3 text-[0.55rem] tracking-[0.3em] uppercase font-semibold" style="color: var(--color-gold-700);">Orders</p>
            </div>

            <a href="{{ route('admin.orders.index') }}"
               id="nav-orders"
               class="flex items-center gap-3 px-3 py-2.5 rounded-[2px] text-xs tracking-[0.15em] uppercase font-medium transition-all duration-200
                      {{ request()->routeIs('admin.orders.*') ? 'text-gold bg-[rgba(212,160,23,0.1)] border border-[rgba(212,160,23,0.2)]' : 'text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] hover:bg-[rgba(212,160,23,0.05)]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                </svg>
                Orders
            </a>
        </nav>

        {{-- User & Sign Out --}}
        <div class="px-4 py-4" style="border-top: 1px solid rgba(212,160,23,0.12);">
            <div class="px-3 py-2 mb-2">
                <p class="text-[0.6rem] tracking-widest uppercase" style="color: var(--color-gold-600);">Signed in as</p>
                <p class="text-xs text-[var(--color-obsidian-200)] truncate mt-0.5">{{ auth()->user()->name ?? '' }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-[2px] text-xs tracking-[0.15em] uppercase font-medium text-[var(--color-obsidian-500)] hover:text-red-400 hover:bg-red-900/10 transition-all duration-200">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                    </svg>
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <div x-show="sidebarOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/60 z-40"
         x-cloak></div>

    {{-- ================================================================
         Main Area
    ================================================================ --}}
    <div class="flex-1 flex flex-col min-h-screen min-w-0 w-full">

        {{-- Top Bar --}}
        <header class="h-16 grid grid-cols-3 items-center px-4 sm:px-8 sticky top-0 z-30 backdrop-blur-md"
                style="border-bottom: 1px solid rgba(212,160,23,0.1); background-color: rgba(18, 18, 18, 0.92);">
            {{-- Left Heading --}}
            <div class="flex items-center justify-start min-w-0">
                @hasSection('heading')
                    <h1 class="font-display text-base sm:text-xl font-light tracking-wide truncate" style="color: var(--color-gold-300);">
                        @yield('heading')
                    </h1>
                @endif
            </div>

            {{-- Center Menu Toggle Button --}}
            <div class="flex items-center justify-center">
                <button @click.stop="sidebarOpen = !sidebarOpen"
                        class="btn-ghost !py-1.5 !px-4 flex items-center gap-2 text-xs tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-400)] hover:text-[var(--color-gold-300)] border border-[rgba(212,160,23,0.25)] hover:border-[var(--color-gold-400)] transition-all cursor-pointer shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <span>Menu</span>
                </button>
            </div>

            {{-- Right Link --}}
            <div class="flex items-center justify-end">
                <a href="{{ route('home') }}"
                   target="_blank"
                   class="text-[0.65rem] tracking-[0.15em] uppercase text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] transition-colors">
                    View Store ↗
                </a>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if (session('success') || session('error'))
            <div class="px-4 sm:px-8 pt-4">
                @if (session('success'))
                    <div class="card-luxury px-5 py-3 border-l-2 border-[var(--color-gold-500)] mb-3">
                        <p class="text-xs tracking-wider text-[var(--color-gold-400)]">{{ session('success') }}</p>
                    </div>
                @endif
                @if (session('error'))
                    <div class="card-luxury px-5 py-3 border-l-2 border-red-500 mb-3">
                        <p class="text-xs tracking-wider text-red-400">{{ session('error') }}</p>
                    </div>
                @endif
            </div>
        @endif

        {{-- Page Content --}}
        <main class="flex-1 p-4 sm:p-6 md:p-8 min-w-0">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="px-4 sm:px-8 py-4" style="border-top: 1px solid rgba(212,160,23,0.08);">
            <p class="text-[0.6rem] tracking-widest uppercase" style="color: var(--color-obsidian-600);">
                WeRush Admin &mdash; &copy; {{ date('Y') }}
            </p>
        </footer>
    </div>
</div>

@stack('scripts')
</body>
</html>
