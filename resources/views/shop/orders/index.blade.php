<x-app-layout>
    <x-slot name="title">My Purchase History — WeRush</x-slot>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
        <div class="mb-12 border-b border-[rgba(212,160,23,0.15)] pb-6">
            <span class="text-[0.6rem] tracking-[0.3em] uppercase text-[var(--color-gold-500)] font-semibold block">
                Olfactory Orders
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-light tracking-widest text-[var(--color-obsidian-100)] uppercase mt-1">
                Purchase History
            </h1>
            <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
                Review and track your orders from WeRush Fragrance House.
            </p>
        </div>

        <div class="space-y-6">
            @forelse($orders as $order)
                <div class="card-luxury p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden group">
                    <div class="space-y-2 text-xs">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="font-display font-medium text-sm tracking-wider text-[var(--color-gold-400)] uppercase" x-text="'#{{ $order->order_number }}'"></span>
                            <span class="text-[0.6rem] tracking-[0.15em] uppercase px-2 py-0.5 rounded-[1px] font-semibold bg-[rgba(212,160,23,0.06)] border border-[rgba(212,160,23,0.15)] text-[var(--color-gold-500)]" x-text="'{{ $order->status->label() }}'"></span>
                        </div>
                        <p class="text-[var(--color-obsidian-400)] tracking-wide">Ordered on {{ $order->created_at->format('M d, Y \a\t h:i A') }}</p>
                        
                        {{-- Items Preview --}}
                        <div class="pt-2 text-[var(--color-obsidian-300)] font-light leading-relaxed">
                            @foreach($order->items as $item)
                                <p>{{ $item->product_name }} ({{ $item->variant_name }}) <span class="text-[var(--color-obsidian-550)]">× {{ $item->quantity }}</span></p>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center gap-6 justify-between w-full md:w-auto border-t md:border-t-0 border-[rgba(212,160,23,0.08)] pt-4 md:pt-0">
                        <div class="text-left md:text-right">
                            <p class="text-[0.55rem] tracking-[0.2em] uppercase text-[var(--color-obsidian-450)]">Total Amount</p>
                            <p class="text-base font-semibold text-[var(--color-gold-400)] mt-0.5">₹{{ number_format($order->total) }}</p>
                        </div>
                        <a href="{{ route('shop.orders.show', $order->id) }}" class="btn-ghost !py-2 !px-4 text-[0.65rem] uppercase tracking-wider font-semibold">
                            View Invoice
                        </a>
                    </div>
                </div>
            @empty
                <div class="border border-[rgba(212,160,23,0.1)] rounded-[2px] p-16 text-center">
                    <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide">You have not placed any orders yet.</p>
                    <a href="{{ route('shop.products.index') }}" class="btn-gold mt-6 inline-flex">
                        Explore Collection
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
