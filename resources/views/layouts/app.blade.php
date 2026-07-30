<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO --}}
    <title>{{ $title ?? config('werush.brand.name') . ' — ' . config('werush.brand.tagline') }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Discover rare and exquisite fragrances at WeRush — Luxury Fragrance House.' }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Styles & Scripts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen antialiased">

    {{-- ================================================================
         Navigation
    ================================================================ --}}
    <header class="fixed top-0 left-0 right-0 z-50 transition-all duration-500"
            x-data="{ scrolled: false }"
            @scroll.window="scrolled = window.scrollY > 40"
            :class="scrolled ? 'bg-[var(--color-obsidian-950)]/95 backdrop-blur-md shadow-[0_1px_0_rgba(212,160,23,0.2)]' : 'bg-transparent'">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <nav class="flex items-center justify-between h-20">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex flex-col leading-none group">
                    <span class="font-display text-2xl font-light tracking-[0.3em] text-gold-gradient uppercase">
                        WeRush
                    </span>
                    <span class="text-[0.5rem] tracking-[0.45em] text-[var(--color-gold-600)] uppercase font-medium mt-0.5">
                        Luxury Fragrance House
                    </span>
                </a>

                {{-- Desktop Navigation --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}"
                       class="text-xs tracking-[0.2em] uppercase font-medium text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors duration-300">
                        Home
                    </a>
                    <a href="{{ route('shop.products.index') }}"
                       class="text-xs tracking-[0.2em] uppercase font-medium text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors duration-300">
                        Collection
                    </a>
                </div>

                {{-- Right Actions --}}
                <div class="flex items-center gap-5">
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                    class="text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors duration-300"
                                    aria-label="Account menu">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0zM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                            </button>
                            <div x-show="open"
                                 @click.outside="open = false"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 translate-y-1"
                                 class="absolute right-0 mt-3 w-48 card-luxury py-1 z-50">
                                <div class="px-4 py-2.5 border-b border-[rgba(212,160,23,0.1)]">
                                    <p class="text-xs text-[var(--color-gold-500)] truncate">{{ auth()->user()->name }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full text-left block px-4 py-2.5 text-xs tracking-[0.1em] uppercase text-[var(--color-obsidian-300)] hover:text-red-400 hover:bg-[var(--color-obsidian-700)] transition-colors">
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                           class="btn-ghost !py-2 !px-4 text-[0.65rem]">
                            Sign In
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    {{-- ================================================================
         Flash Messages
    ================================================================ --}}
    @if (session('success') || session('error'))
        <div class="fixed top-24 right-6 z-50 max-w-sm space-y-2">
            @if (session('success'))
                <div class="card-luxury px-5 py-4 border-l-2 border-[var(--color-gold-500)] animate-fade-in-up"
                     x-data="{ show: true }"
                     x-show="show"
                     x-init="setTimeout(() => show = false, 5000)">
                    <p class="text-xs tracking-wider text-[var(--color-gold-400)]">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="card-luxury px-5 py-4 border-l-2 border-red-500 animate-fade-in-up"
                     x-data="{ show: true }"
                     x-show="show"
                     x-init="setTimeout(() => show = false, 5000)">
                    <p class="text-xs tracking-wider text-red-400">{{ session('error') }}</p>
                </div>
            @endif
        </div>
    @endif

    {{-- ================================================================
         Page Content
    ================================================================ --}}
    <main class="pt-20">
        {{ $slot }}
    </main>

    {{-- ================================================================
         Footer
    ================================================================ --}}
    <footer class="border-t border-[rgba(212,160,23,0.15)] mt-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

                {{-- Brand --}}
                <div class="md:col-span-2">
                    <div class="flex flex-col leading-none mb-6">
                        <span class="font-display text-3xl font-light tracking-[0.3em] text-gold-gradient uppercase">
                            WeRush
                        </span>
                        <span class="text-[0.55rem] tracking-[0.45em] text-[var(--color-gold-600)] uppercase font-medium mt-1">
                            Luxury Fragrance House
                        </span>
                    </div>
                    <p class="text-sm text-[var(--color-obsidian-400)] leading-relaxed max-w-xs">
                        Curating the world's most exceptional fragrances for those who seek beauty in every detail.
                    </p>
                </div>

                {{-- Links --}}
                <div>
                    <h4 class="text-[0.65rem] tracking-[0.3em] uppercase font-semibold text-[var(--color-gold-600)] mb-5">
                        Navigation
                    </h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('shop.products.index') }}" class="text-xs text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] transition-colors tracking-wide">All Fragrances</a></li>
                        @auth
                            <li><a href="{{ route('logout') }}" class="text-xs text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] transition-colors tracking-wide">Sign Out</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="text-xs text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] transition-colors tracking-wide">Sign In</a></li>
                            <li><a href="{{ route('register') }}" class="text-xs text-[var(--color-obsidian-400)] hover:text-[var(--color-gold-400)] transition-colors tracking-wide">Create Account</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-[rgba(212,160,23,0.1)] flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-xs text-[var(--color-obsidian-500)] tracking-wider">
                    &copy; {{ date('Y') }} {{ config('werush.brand.name') }}. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
