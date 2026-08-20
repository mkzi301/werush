<x-app-layout>
    <x-slot name="title">My Bespoke Profile — WeRush</x-slot>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12" x-data="{ activeTab: 'overview' }">

        {{-- ============================================================
             Dashboard Header
        ============================================================ --}}
        <div class="mb-12 border-b border-[rgba(212,160,23,0.15)] pb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <span class="text-[0.6rem] tracking-[0.3em] uppercase text-[var(--color-gold-500)] font-semibold block">
                    Bespoke Members Circle
                </span>
                <h1 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase mt-1">
                    {{ auth()->user()->name }}
                </h1>
                <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
                    Track your purchase history, manage delivery details, and configure profile parameters.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-ghost !py-2 !px-5 text-[0.65rem] uppercase tracking-wider font-semibold">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>

        {{-- ============================================================
             Main Grid Layout
        ============================================================ --}}
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">

            {{-- Sidebar Navigation --}}
            <aside class="flex flex-row overflow-x-auto md:flex-col md:overflow-x-visible md:space-y-1 pb-4 md:pb-0 gap-2 scrollbar-none border-b border-[rgba(212,160,23,0.1)] md:border-none mb-6 md:mb-0 md:col-span-4 lg:col-span-3 shrink-0">
                <button @click="activeTab = 'overview'"
                        :class="activeTab === 'overview' ? 'text-[var(--color-gold-400)] bg-[rgba(212,160,23,0.08)] border-b-2 md:border-b-0 md:border-l-2 border-[var(--color-gold-500)] font-semibold' : 'text-[var(--color-obsidian-300)] hover:bg-[rgba(212,160,23,0.03)]'"
                        class="whitespace-nowrap flex-shrink-0 md:w-full md:text-left px-4 py-3 text-xs tracking-[0.2em] uppercase font-medium transition-all duration-300 cursor-pointer">
                    Overview
                </button>
                <button @click="activeTab = 'orders'"
                        :class="activeTab === 'orders' ? 'text-[var(--color-gold-400)] bg-[rgba(212,160,23,0.08)] border-b-2 md:border-b-0 md:border-l-2 border-[var(--color-gold-500)] font-semibold' : 'text-[var(--color-obsidian-300)] hover:bg-[rgba(212,160,23,0.03)]'"
                        class="whitespace-nowrap flex-shrink-0 md:w-full md:text-left px-4 py-3 text-xs tracking-[0.2em] uppercase font-medium transition-all duration-300 cursor-pointer">
                    My Orders ({{ $orders->count() }})
                </button>
                <button @click="activeTab = 'wishlist'"
                        :class="activeTab === 'wishlist' ? 'text-[var(--color-gold-400)] bg-[rgba(212,160,23,0.08)] border-b-2 md:border-b-0 md:border-l-2 border-[var(--color-gold-500)] font-semibold' : 'text-[var(--color-obsidian-300)] hover:bg-[rgba(212,160,23,0.03)]'"
                        class="whitespace-nowrap flex-shrink-0 md:w-full md:text-left px-4 py-3 text-xs tracking-[0.2em] uppercase font-medium transition-all duration-300 cursor-pointer">
                    Wishlist ({{ $wishlistItems->count() }})
                </button>
                <button @click="activeTab = 'cart'"
                        :class="activeTab === 'cart' ? 'text-[var(--color-gold-400)] bg-[rgba(212,160,23,0.08)] border-b-2 md:border-b-0 md:border-l-2 border-[var(--color-gold-500)] font-semibold' : 'text-[var(--color-obsidian-300)] hover:bg-[rgba(212,160,23,0.03)]'"
                        class="whitespace-nowrap flex-shrink-0 md:w-full md:text-left px-4 py-3 text-xs tracking-[0.2em] uppercase font-medium transition-all duration-300 cursor-pointer">
                    Cart Items ({{ $cartItems->sum('quantity') }})
                </button>
                <button @click="activeTab = 'profile'"
                        :class="activeTab === 'profile' ? 'text-[var(--color-gold-400)] bg-[rgba(212,160,23,0.08)] border-b-2 md:border-b-0 md:border-l-2 border-[var(--color-gold-500)] font-semibold' : 'text-[var(--color-obsidian-300)] hover:bg-[rgba(212,160,23,0.03)]'"
                        class="whitespace-nowrap flex-shrink-0 md:w-full md:text-left px-4 py-3 text-xs tracking-[0.2em] uppercase font-medium transition-all duration-300 cursor-pointer">
                    Profile Management
                </button>
                <button @click="activeTab = 'addresses'"
                        :class="activeTab === 'addresses' ? 'text-[var(--color-gold-400)] bg-[rgba(212,160,23,0.08)] border-b-2 md:border-b-0 md:border-l-2 border-[var(--color-gold-500)] font-semibold' : 'text-[var(--color-obsidian-300)] hover:bg-[rgba(212,160,23,0.03)]'"
                        class="whitespace-nowrap flex-shrink-0 md:w-full md:text-left px-4 py-3 text-xs tracking-[0.2em] uppercase font-medium transition-all duration-300 cursor-pointer">
                    Addresses ({{ $addresses->count() }})
                </button>
            </aside>

            {{-- Main Content Area --}}
            <main class="md:col-span-8 lg:col-span-9 min-w-0 w-full">

                {{-- Overview Tab --}}
                <div x-show="activeTab === 'overview'" class="space-y-8 animate-fade-in-up">
                    
                    {{-- Stats Summary --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="card-luxury p-5 text-center cursor-pointer min-w-0 transition-all duration-300 hover:border-[var(--color-gold-500)]/30" @click="activeTab = 'orders'">
                            <span class="text-[0.55rem] sm:text-[0.6rem] tracking-[0.15em] text-[var(--color-gold-600)] font-bold uppercase block mb-1 truncate">Orders Placed</span>
                            <span class="font-display text-2xl md:text-3xl font-light text-[var(--color-gold-300)]">{{ $orders->count() }}</span>
                        </div>
                        <div class="card-luxury p-5 text-center cursor-pointer min-w-0 transition-all duration-300 hover:border-[var(--color-gold-500)]/30" @click="activeTab = 'wishlist'">
                            <span class="text-[0.55rem] sm:text-[0.6rem] tracking-[0.15em] text-[var(--color-gold-600)] font-bold uppercase block mb-1 truncate">Wishlist Saves</span>
                            <span class="font-display text-2xl md:text-3xl font-light text-[var(--color-gold-300)]">{{ $wishlistItems->count() }}</span>
                        </div>
                        <div class="card-luxury p-5 text-center cursor-pointer min-w-0 transition-all duration-300 hover:border-[var(--color-gold-500)]/30" @click="activeTab = 'cart'">
                            <span class="text-[0.55rem] sm:text-[0.6rem] tracking-[0.15em] text-[var(--color-gold-600)] font-bold uppercase block mb-1 truncate">Bag Quantities</span>
                            <span class="font-display text-2xl md:text-3xl font-light text-[var(--color-gold-300)]">{{ $cartItems->sum('quantity') }}</span>
                        </div>
                        <div class="card-luxury p-5 text-center cursor-pointer min-w-0 transition-all duration-300 hover:border-[var(--color-gold-500)]/30" @click="activeTab = 'addresses'">
                            <span class="text-[0.55rem] sm:text-[0.6rem] tracking-[0.15em] text-[var(--color-gold-600)] font-bold uppercase block mb-1 truncate">Saved Addresses</span>
                            <span class="font-display text-2xl md:text-3xl font-light text-[var(--color-gold-300)]">{{ $addresses->count() }}</span>
                        </div>
                    </div>

                    <div class="card-luxury p-5 sm:p-8 relative overflow-hidden min-w-0">
                        <h3 class="font-display text-xl tracking-wider text-[var(--color-gold-400)] uppercase mb-6 pb-3 border-b border-[rgba(212,160,23,0.1)]">
                            Account Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs font-light">
                            <div class="min-w-0">
                                <p class="text-[0.6rem] tracking-[0.15em] uppercase text-[var(--color-gold-600)] font-semibold mb-1">Name</p>
                                <p class="text-[var(--color-obsidian-200)] text-sm font-normal truncate">{{ auth()->user()->name }}</p>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[0.6rem] tracking-[0.15em] uppercase text-[var(--color-gold-600)] font-semibold mb-1">Email</p>
                                <p class="text-[var(--color-obsidian-200)] text-sm font-normal break-all sm:break-words">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[0.6rem] tracking-[0.15em] uppercase text-[var(--color-gold-600)] font-semibold mb-1">Phone</p>
                                <p class="text-[var(--color-obsidian-200)] text-sm font-normal">{{ auth()->user()->phone ?? 'Not provided' }}</p>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[0.6rem] tracking-[0.15em] uppercase text-[var(--color-gold-600)] font-semibold mb-1">Membership</p>
                                <p class="text-[var(--color-gold-500)] text-sm uppercase font-semibold tracking-wider">Active Client</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Orders Tab --}}
                <div x-show="activeTab === 'orders'" class="space-y-6 animate-fade-in-up" x-cloak>
                    <div class="card-luxury p-5 sm:p-8">
                        <h3 class="font-display text-xl tracking-wider text-[var(--color-gold-400)] uppercase mb-6">
                            My Purchase Orders
                        </h3>
                        
                        @if($orders->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-xs font-light text-left text-[var(--color-obsidian-300)]">
                                    <thead class="bg-[var(--color-obsidian-900)] text-[var(--color-gold-400)] uppercase tracking-wider text-[0.6rem] border-b border-[rgba(212,160,23,0.15)]">
                                        <tr>
                                            <th class="px-4 py-3">Order Ref</th>
                                            <th class="px-4 py-3">Date</th>
                                            <th class="px-4 py-3">Amount</th>
                                            <th class="px-4 py-3">Status</th>
                                            <th class="px-4 py-3 text-right">Invoice</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[rgba(212,160,23,0.06)]">
                                        @foreach($orders as $order)
                                            <tr class="hover:bg-[rgba(212,160,23,0.01)] transition-colors">
                                                <td class="px-4 py-3 font-semibold text-white">#{{ $order->order_number }}</td>
                                                <td class="px-4 py-3 text-[var(--color-obsidian-450)]">{{ $order->created_at->format('M d, Y') }}</td>
                                                <td class="px-4 py-3 font-semibold text-[var(--color-gold-400)]">₹{{ number_format($order->total) }}</td>
                                                <td class="px-4 py-3">
                                                    <span class="px-1.5 py-0.5 text-[0.55rem] font-semibold bg-[rgba(212,160,23,0.06)] text-[var(--color-gold-500)] border border-[rgba(212,160,23,0.1)] uppercase">
                                                        {{ $order->status->label() }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-right">
                                                    <a href="{{ route('shop.orders.show', $order->id) }}" class="text-[var(--color-gold-500)] hover:underline">
                                                        View
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="border border-[rgba(212,160,23,0.1)] rounded-[2px] p-6 text-center">
                                <p class="text-xs text-[var(--color-obsidian-400)]">No orders placed yet. Explore our collections to discover your signature fragrance.</p>
                                <a href="{{ route('shop.products.index') }}" class="btn-gold mt-6 inline-flex">
                                    Browse Catalogue
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Wishlist Tab --}}
                <div x-show="activeTab === 'wishlist'" class="space-y-6 animate-fade-in-up" x-cloak>
                    <div class="card-luxury p-5 sm:p-8">
                        <h3 class="font-display text-xl tracking-wider text-[var(--color-gold-400)] uppercase mb-6">
                            My Saved Fragrances
                        </h3>
                        
                        @if($wishlistItems->isNotEmpty())
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($wishlistItems as $wlItem)
                                    @php
                                        $wlProduct = $wlItem->product;
                                        $wlImage = $wlProduct->primary_image?->thumbnail_url ?? asset('placeholder.png');
                                    @endphp
                                    <div class="flex gap-4 p-4 border border-[rgba(212,160,23,0.1)] bg-[var(--color-obsidian-900)] items-center">
                                        <div class="w-12 aspect-[3/4] overflow-hidden border border-[rgba(212,160,23,0.15)] flex-shrink-0">
                                            <img src="{{ $wlImage }}" alt="{{ $wlProduct->name }}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="flex-1 min-w-0 text-xs font-light">
                                            <h4 class="text-white font-semibold uppercase truncate">{{ $wlProduct->name }}</h4>
                                            <p class="text-[var(--color-gold-500)] text-[0.65rem] tracking-wider mt-0.5">{{ $wlProduct->brand->name ?? '' }}</p>
                                            <p class="text-[var(--color-gold-400)] font-semibold mt-1">₹{{ number_format($wlProduct->sale_price ?? $wlProduct->base_price) }}</p>
                                        </div>
                                        <div class="flex flex-col gap-2">
                                            @if($wlProduct->stock > 0 && $wlProduct->variants->isNotEmpty())
                                                <form method="POST" action="{{ route('shop.cart.store') }}">
                                                    @csrf
                                                    <input type="hidden" name="product_variant_id" value="{{ $wlProduct->variants->first()->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn-gold !py-1 !px-2.5 text-[0.55rem] uppercase tracking-wider font-semibold">
                                                        Add to Bag
                                                    </button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('shop.wishlist.destroy', $wlProduct->id) }}">
                                                @csrf
                                                <button type="submit" class="btn-ghost !py-1 !px-2.5 text-[0.55rem] text-red-400 border-red-500/20 hover:border-red-500 uppercase tracking-wider">
                                                    Remove
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="border border-[rgba(212,160,23,0.1)] rounded-[2px] p-6 text-center">
                                <p class="text-xs text-[var(--color-obsidian-400)] font-light">Your wishlist catalog is currently empty.</p>
                                <a href="{{ route('shop.products.index') }}" class="btn-gold mt-6 inline-flex">
                                    Add Fragrances
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Cart Tab --}}
                <div x-show="activeTab === 'cart'" class="space-y-6 animate-fade-in-up" x-cloak>
                    <div class="card-luxury p-5 sm:p-8">
                        <h3 class="font-display text-xl tracking-wider text-[var(--color-gold-400)] uppercase mb-6">
                            My Active Shopping Bag
                        </h3>
                        
                        @if($cartItems->isNotEmpty())
                            <div class="space-y-4">
                                @foreach($cartItems as $cItem)
                                    @php
                                        $cVariant = $cItem->variant;
                                        $cImage = $cVariant->product->primary_image?->thumbnail_url ?? asset('placeholder.png');
                                    @endphp
                                    <div class="flex gap-4 p-4 border border-[rgba(212,160,23,0.1)] bg-[var(--color-obsidian-900)] items-center text-xs">
                                        <div class="w-12 aspect-[3/4] overflow-hidden border border-[rgba(212,160,23,0.15)] flex-shrink-0">
                                            <img src="{{ $cImage }}" alt="{{ $cVariant->product->name }}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="flex-1 min-w-0 font-light">
                                            <h4 class="text-white font-semibold uppercase truncate">{{ $cVariant->product->name }}</h4>
                                            <p class="text-[var(--color-gold-500)] text-[0.65rem] tracking-wider mt-0.5">{{ $cVariant->name }} (Qty: {{ $cItem->quantity }})</p>
                                            <p class="text-[var(--color-gold-400)] font-semibold mt-1">₹{{ number_format(($cVariant->price ?? $cVariant->product->sale_price ?? $cVariant->product->base_price) * $cItem->quantity) }}</p>
                                        </div>
                                        <div>
                                            <form method="POST" action="{{ route('shop.cart.destroy', $cVariant->id) }}">
                                                @csrf
                                                <button type="submit" class="btn-ghost !py-1 !px-2.5 text-[0.55rem] text-red-400 border-red-500/20 hover:border-red-500 uppercase tracking-wider">
                                                    Remove
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="pt-4 border-t border-[rgba(212,160,23,0.1)] flex justify-between items-center">
                                    <span class="text-xs text-[var(--color-obsidian-300)]">Complete your luxury order.</span>
                                    <a href="{{ route('shop.checkout') }}" class="btn-gold !py-2 !px-6 text-xs uppercase tracking-wider font-semibold">
                                        Proceed to Checkout
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="border border-[rgba(212,160,23,0.1)] rounded-[2px] p-6 text-center">
                                <p class="text-xs text-[var(--color-obsidian-400)] font-light">Your shopping bag is empty.</p>
                                <a href="{{ route('shop.products.index') }}" class="btn-gold mt-6 inline-flex">
                                    Shop Now
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Profile Management Tab --}}
                <div x-show="activeTab === 'profile'" class="space-y-8 animate-fade-in-up" x-cloak>
                    
                    {{-- Profile Details Update Form --}}
                    <div class="card-luxury p-5 sm:p-8">
                        <h3 class="font-display text-xl tracking-wider text-[var(--color-gold-400)] uppercase mb-6">
                            Profile Details
                        </h3>
                        <form method="POST" action="{{ route('shop.profile.update') }}" class="space-y-5">
                            @csrf
                            <div>
                                <label for="update_name" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                                    Full Name
                                </label>
                                <input id="update_name"
                                       class="input-luxury"
                                       type="text"
                                       name="name"
                                       value="{{ old('name', auth()->user()->name) }}"
                                       required>
                                <x-input-error :messages="$errors->get('name')" class="mt-1" />
                            </div>

                            <div>
                                <label for="update_phone" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                                    Phone Number
                                </label>
                                <input id="update_phone"
                                       class="input-luxury"
                                       type="text"
                                       name="phone"
                                       value="{{ old('phone', auth()->user()->phone) }}"
                                       required>
                                <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="btn-gold">
                                    Update Details
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Password Update Form --}}
                    <div class="card-luxury p-5 sm:p-8">
                        <h3 class="font-display text-xl tracking-wider text-[var(--color-gold-400)] uppercase mb-6">
                            Security Settings
                        </h3>
                        <form method="POST" action="{{ route('shop.profile.password') }}" class="space-y-5">
                            @csrf
                            <div>
                                <label for="update_current_password" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                                    Current Password
                                </label>
                                <input id="update_current_password"
                                       class="input-luxury"
                                       type="password"
                                       name="current_password"
                                       required
                                       placeholder="Enter current password">
                                <x-input-error :messages="$errors->get('current_password')" class="mt-1" />
                            </div>

                            <div>
                                <label for="update_new_password" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                                    New Password
                                </label>
                                <input id="update_new_password"
                                       class="input-luxury"
                                       type="password"
                                       name="password"
                                       required
                                       placeholder="Minimum 8 characters">
                                <x-input-error :messages="$errors->get('password')" class="mt-1" />
                            </div>

                            <div>
                                <label for="update_new_password_confirmation" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                                    Confirm New Password
                                </label>
                                <input id="update_new_password_confirmation"
                                       class="input-luxury"
                                       type="password"
                                       name="password_confirmation"
                                       required
                                       placeholder="Retype new password">
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="btn-gold">
                                    Update Password
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Logout Other Devices --}}
                    <div class="card-luxury p-5 sm:p-8">
                        <h3 class="font-display text-xl tracking-wider text-[var(--color-gold-400)] uppercase mb-4">
                            Logout Other Devices
                        </h3>
                        <p class="text-xs text-[var(--color-obsidian-400)] font-light mb-6">
                            Terminate your active sessions on all other web browsers and mobile devices.
                        </p>
                        <form method="POST" action="{{ route('shop.profile.logout_others') }}" class="space-y-5">
                            @csrf
                            <div>
                                <label for="logout_current_password" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                                    Current Password
                                </label>
                                <input id="logout_current_password"
                                       class="input-luxury"
                                       type="password"
                                       name="current_password"
                                       required
                                       placeholder="Enter password to confirm">
                                <x-input-error :messages="$errors->get('current_password')" class="mt-1" />
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="btn-ghost !border-yellow-500/20 hover:!border-yellow-500 uppercase tracking-widest text-[0.65rem] font-semibold cursor-pointer">
                                    Logout Other Sessions
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Delete Account --}}
                    <div class="card-luxury p-5 sm:p-8 border-l-2 border-red-500/30">
                        <h3 class="font-display text-xl tracking-wider text-red-400 uppercase mb-4">
                            Delete Account
                        </h3>
                        <p class="text-xs text-[var(--color-obsidian-400)] font-light mb-6">
                            Once your account is deleted, all of its resources, wishlist, and active cart data will be permanently removed.
                        </p>
                        <form method="POST" action="{{ route('shop.profile.delete') }}" class="space-y-5">
                            @csrf
                            <div>
                                <label for="delete_confirm_password" class="block text-[0.65rem] tracking-[0.2em] uppercase font-semibold text-[var(--color-gold-600)] mb-1.5">
                                    Confirm Password
                                </label>
                                <input id="delete_confirm_password"
                                       class="input-luxury !border-red-500/20 focus:!border-red-500"
                                       type="password"
                                       name="confirm_password"
                                       required
                                       placeholder="Enter password to confirm deletion">
                                <x-input-error :messages="$errors->get('confirm_password')" class="mt-1" />
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="btn-ghost !border-red-500/20 hover:!border-red-500 !text-red-400 uppercase tracking-widest text-[0.65rem] font-semibold cursor-pointer">
                                    Delete Account
                                </button>
                            </div>
                        </form>
                    </div>

                </div>

                {{-- Addresses Tab --}}
                <div x-show="activeTab === 'addresses'" class="space-y-6 animate-fade-in-up" x-cloak>
                    <div class="card-luxury p-5 sm:p-8">
                        <h3 class="font-display text-xl tracking-wider text-[var(--color-gold-400)] uppercase mb-6">
                            My Delivery Addresses
                        </h3>
                        
                        @if($addresses->isNotEmpty())
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($addresses as $address)
                                    <div class="border border-[rgba(212,160,23,0.15)] p-5 bg-[var(--color-obsidian-900)] rounded-[2px] relative">
                                        <div class="text-xs text-[var(--color-obsidian-300)] space-y-1 font-light">
                                            <div class="flex justify-between items-center">
                                                <span class="font-semibold text-[var(--color-gold-400)] uppercase tracking-wider text-[0.55rem] bg-[rgba(212,160,23,0.06)] px-2 py-0.5">{{ $address->label }}</span>
                                                @if($address->is_default)
                                                    <span class="text-[0.55rem] text-green-500 uppercase tracking-widest font-semibold">(Default)</span>
                                                @endif
                                            </div>
                                            <p class="font-semibold text-white mt-1">{{ $address->recipient_name }}</p>
                                            <p>{{ $address->line1 }}</p>
                                            @if($address->line2)
                                                <p>{{ $address->line2 }}</p>
                                            @endif
                                            <p>{{ $address->city }}, {{ $address->state }} - {{ $address->postal_code }}</p>
                                            <p class="text-[var(--color-obsidian-450)]">Tel: {{ $address->phone }}</p>
                                        </div>
                                        <div class="mt-4 pt-3 border-t border-[rgba(212,160,23,0.05)] flex justify-end">
                                            <form method="POST" action="{{ route('shop.addresses.destroy', $address->id) }}">
                                                @csrf
                                                <button type="submit" class="text-[0.6rem] text-red-400 hover:text-red-300 uppercase tracking-wider font-semibold">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="border border-[rgba(212,160,23,0.1)] rounded-[2px] p-6 text-center">
                                <p class="text-xs text-[var(--color-obsidian-400)]">No saved delivery addresses found.</p>
                            </div>
                        @endif
                    </div>
                </div>

            </main>
        </div>
    </div>
</x-app-layout>
