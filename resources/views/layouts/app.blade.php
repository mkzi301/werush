<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('images/werush-favicon.png') }}">

    {{-- SEO --}}
    <title>{{ $title ?? config('werush.brand.name') . ' — ' . config('werush.brand.tagline') }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Discover rare and exquisite fragrances at WeRush — Luxury Fragrance House.' }}">
    <link rel="canonical" href="{{ $canonicalUrl ?? url()->current() }}">

    <meta property="og:site_name" content="{{ config('werush.brand.name') }}">
    <meta property="og:title" content="{{ $title ?? config('werush.brand.name') }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'Discover rare and exquisite fragrances.' }}">
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:url" content="{{ $canonicalUrl ?? url()->current() }}">
    <?php if (isset($ogImage)): ?>
        <meta property="og:image" content="{{ $ogImage }}">
    <?php endif; ?>

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? config('werush.brand.name') }}">
    <meta name="twitter:description" content="{{ $metaDescription ?? 'Discover rare and exquisite fragrances.' }}">
    <?php if (isset($ogImage)): ?>
        <meta name="twitter:image" content="{{ $ogImage }}">
    <?php endif; ?>

    {{-- SEO Organization Schema --}}
    @php
        $orgSchema = [
            "@context" => "https://schema.org",
            "@type" => "Organization",
            "name" => config('werush.brand.name'),
            "url" => url('/'),
            "logo" => asset('images/werush-logo.png'),
            "sameAs" => [
                "https://www.facebook.com/werush",
                "https://twitter.com/werush",
                "https://www.instagram.com/werush"
            ]
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES) !!}
    </script>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Styles & Scripts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen antialiased bg-[var(--color-obsidian-950)] text-white"
      x-data="{
          cartOpen: false,
          cartCount: 0,
          items: [],
          totals: { subtotal: 0, discount: 0, tax: 0, shipping: 0, grand_total: 0 },
          mobileMenuOpen: false,
          fetchCart() {
              if ({{ auth()->check() ? 'true' : 'false' }}) {
                  fetch('{{ route('shop.cart.index') }}', { headers: { 'Accept': 'application/json' } })
                      .then(res => res.json())
                      .then(data => {
                          this.items = data.items;
                          this.totals = data.totals;
                          this.cartCount = data.count;
                      });
              }
          },
          updateQty(variantId, qty) {
              fetch('/cart/update/' + variantId, {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': '{{ csrf_token() }}',
                      'Accept': 'application/json'
                  },
                  body: JSON.stringify({ quantity: qty })
              })
              .then(res => res.json())
              .then(() => this.fetchCart());
          },
          removeItem(variantId) {
              fetch('/cart/remove/' + variantId, {
                  method: 'POST',
                  headers: {
                      'X-CSRF-TOKEN': '{{ csrf_token() }}',
                      'Accept': 'application/json'
                  }
              })
              .then(res => res.json())
              .then(() => this.fetchCart());
          }
      }"
      @cart-updated.window="fetchCart()">

    {{-- ================================================================
         Navigation
    ================================================================ --}}
    <header class="fixed top-0 left-0 right-0 z-50 transition-all duration-500"
            x-data="{ scrolled: false }"
            @scroll.window="scrolled = window.scrollY > 40"
            :class="scrolled ? 'bg-[var(--color-obsidian-950)]/95 backdrop-blur-md shadow-[0_1px_0_rgba(212,160,23,0.2)]' : 'bg-transparent'">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <nav class="flex md:grid md:grid-cols-3 items-center justify-between h-20">

                {{-- Logo --}}
                <div class="flex items-center justify-start">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                        <img src="{{ asset('images/werush-logo.png') }}" alt="WeRush Logo" style="height: 32px !important; max-height: 32px !important; width: auto !important;" class="object-contain shrink-0" />
                        <span class="font-display text-base md:text-xl font-light tracking-[0.2em] md:tracking-[0.25em] text-gold-gradient uppercase group-hover:text-[var(--color-gold-400)] transition-colors">
                            WeRush
                        </span>
                    </a>
                </div>

                {{-- Desktop Navigation --}}
                <div class="hidden md:flex items-center justify-center gap-8">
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
                <div class="flex items-center justify-end gap-5">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="hidden sm:inline-block text-xs tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-400)] hover:text-[var(--color-gold-300)] transition-colors">
                                Admin Dashboard
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}"
                               class="hidden sm:inline-block text-xs tracking-[0.2em] uppercase font-semibold text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                                My Account
                            </a>
                            
                            {{-- Wishlist Icon --}}
                            <a href="{{ route('shop.wishlist.index') }}"
                               class="text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors relative"
                               aria-label="Wishlist">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                </svg>
                                @php $wlCount = auth()->user()->wishlists()->count(); @endphp
                                @if($wlCount > 0)
                                    <span class="absolute -top-1.5 -right-1.5 bg-[var(--color-gold-500)] text-black font-semibold text-[0.55rem] w-4 h-4 rounded-full flex items-center justify-center">
                                        {{ $wlCount }}
                                    </span>
                                @endif
                            </a>

                            {{-- Cart Icon --}}
                            <button @click="cartOpen = true"
                                    class="text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors relative cursor-pointer"
                                    aria-label="Cart">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                                </svg>
                                <span class="absolute -top-1.5 -right-1.5 bg-[var(--color-gold-500)] text-black font-semibold text-[0.55rem] w-4 h-4 rounded-full flex items-center justify-center animate-pulse"
                                      x-text="cartCount"
                                      x-show="cartCount > 0"></span>
                            </button>
                        @endif

                        {{-- Dropdown Menu --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                    class="text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors duration-300 cursor-pointer"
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
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}"
                                       class="block px-4 py-2 text-xs tracking-[0.1em] uppercase text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] hover:bg-[var(--color-obsidian-750)] transition-colors">
                                        Admin Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('dashboard') }}"
                                       class="block px-4 py-2 text-xs tracking-[0.1em] uppercase text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] hover:bg-[var(--color-obsidian-750)] transition-colors">
                                        My Profile
                                    </a>
                                    <a href="{{ route('shop.orders.index') }}"
                                       class="block px-4 py-2 text-xs tracking-[0.1em] uppercase text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] hover:bg-[var(--color-obsidian-750)] transition-colors">
                                        My Orders
                                    </a>
                                    <a href="{{ route('shop.wishlist.index') }}"
                                       class="block px-4 py-2 text-xs tracking-[0.1em] uppercase text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] hover:bg-[var(--color-obsidian-750)] transition-colors">
                                        Wishlist
                                    </a>
                                    <button type="button"
                                            @click="cartOpen = true; open = false"
                                            class="w-full text-left block px-4 py-2 text-xs tracking-[0.1em] uppercase text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] hover:bg-[var(--color-obsidian-750)] transition-colors cursor-pointer">
                                        Shopping Bag
                                    </button>
                                @endif
                                <div class="border-t border-[rgba(212,160,23,0.1)] my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full text-left block px-4 py-2 text-xs tracking-[0.1em] uppercase text-[var(--color-obsidian-300)] hover:text-red-400 hover:bg-[var(--color-obsidian-750)] transition-colors cursor-pointer">
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-xs tracking-[0.15em] uppercase font-semibold text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}"
                           class="btn-ghost !py-2 !px-4 text-[0.65rem]">
                            Register
                        </a>
                    @endauth

                    {{-- Mobile Menu Hamburger Button --}}
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                            class="md:hidden text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors duration-300 cursor-pointer p-1"
                            aria-label="Toggle Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path :class="mobileMenuOpen ? 'hidden' : 'inline-flex'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            <path :class="mobileMenuOpen ? 'inline-flex' : 'hidden'" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    {{-- Mobile Navigation Overlay --}}
    <div x-show="mobileMenuOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         @click.outside="mobileMenuOpen = false"
         class="fixed top-20 left-0 right-0 z-40 bg-[var(--color-obsidian-950)] border-b border-[rgba(212,160,23,0.15)] shadow-2xl md:hidden px-6 py-8"
         x-cloak>
        <div class="flex flex-col items-center justify-center text-center gap-6 py-4">
            <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="text-sm tracking-[0.2em] uppercase font-medium text-white hover:text-[var(--color-gold-400)] py-2 transition-colors">Home</a>
            <a href="{{ route('shop.products.index') }}" @click="mobileMenuOpen = false" class="text-sm tracking-[0.2em] uppercase font-medium text-white hover:text-[var(--color-gold-400)] py-2 transition-colors">Collection</a>
            
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" @click="mobileMenuOpen = false" class="text-sm tracking-[0.2em] uppercase font-medium text-[var(--color-gold-400)] hover:text-[var(--color-gold-300)] py-2 transition-colors">Admin Dashboard</a>
                @else
                    <a href="{{ route('dashboard') }}" @click="mobileMenuOpen = false" class="text-sm tracking-[0.2em] uppercase font-medium text-white hover:text-[var(--color-gold-400)] py-2 transition-colors">My Account</a>
                    <a href="{{ route('shop.wishlist.index') }}" @click="mobileMenuOpen = false" class="text-sm tracking-[0.2em] uppercase font-medium text-white hover:text-[var(--color-gold-400)] py-2 transition-colors flex items-center justify-center gap-2">
                        <span>Wishlist</span>
                        @php $wlCount = auth()->user()->wishlists()->count(); @endphp
                        @if($wlCount > 0)
                            <span class="bg-[var(--color-gold-500)] text-black font-semibold text-[0.6rem] px-2 py-0.5 rounded-full">
                                {{ $wlCount }}
                            </span>
                        @endif
                    </a>
                    <button type="button" @click="cartOpen = true; mobileMenuOpen = false" class="text-sm tracking-[0.2em] uppercase font-medium text-white hover:text-[var(--color-gold-400)] py-2 transition-colors flex items-center justify-center gap-2 cursor-pointer">
                        <span>Cart</span>
                        <span class="bg-[var(--color-gold-500)] text-black font-semibold text-[0.6rem] px-2 py-0.5 rounded-full" x-text="cartCount" x-show="cartCount > 0"></span>
                    </button>
                @endif
                
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" @click="mobileMenuOpen = false" class="text-sm tracking-[0.2em] uppercase font-medium text-red-400 hover:text-red-300 py-2 transition-colors cursor-pointer w-full text-center">
                        Sign Out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" @click="mobileMenuOpen = false" class="text-sm tracking-[0.2em] uppercase font-medium text-white hover:text-[var(--color-gold-400)] py-2 transition-colors">Sign In</a>
                <a href="{{ route('register') }}" @click="mobileMenuOpen = false" class="btn-ghost text-center py-2.5 px-6 text-[0.65rem] tracking-[0.2em]">Register</a>
            @endauth
        </div>
    </div>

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
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    {{-- ================================================================
         Footer
    ================================================================ --}}
    <footer class="border-t border-[rgba(212,160,23,0.15)] mt-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

                {{-- Brand --}}
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 md:gap-4 mb-6">
                        <img src="{{ asset('images/werush-logo.png') }}" alt="WeRush Logo" style="height: 40px !important; max-height: 40px !important; width: auto !important;" class="object-contain shrink-0" />
                        <div class="flex flex-col leading-none">
                            <span class="font-display text-2xl md:text-3xl font-light tracking-[0.25em] md:tracking-[0.3em] text-gold-gradient uppercase">
                                WeRush
                            </span>
                        </div>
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

    <x-toast />

    @include('shop.cart-drawer')

    @stack('scripts')
</body>
</html>
