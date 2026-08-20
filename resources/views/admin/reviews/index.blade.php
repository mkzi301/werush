@extends('layouts.admin')

@section('title', 'Product Reviews')
@section('heading', 'Product Reviews')

@section('content')
<div class="min-h-screen bg-[var(--color-obsidian-900)] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-8">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-6 border-b border-[rgba(212,160,23,0.15)]">
            <div>
                <h1 class="text-2xl sm:text-3xl font-light text-[var(--color-gold-400)] uppercase tracking-wider">
                    Customer Review Moderation
                </h1>
                <p class="text-xs text-zinc-400 mt-1">Audit, approve, or reject customer ratings, text reviews, and photo submissions.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs text-zinc-400 hover:text-[var(--color-gold-400)] uppercase tracking-wider underline">
                &larr; Back to Dashboard
            </a>
        </div>

        @if (session('success'))
            <div class="p-4 bg-emerald-950/60 border border-emerald-500/40 rounded text-emerald-300 text-xs tracking-wider">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filter Tabs & Search -->
        <div class="flex flex-col md:flex-row justify-between items-stretch md:items-center gap-4 card-luxury p-4">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.reviews.index') }}?status=pending" class="px-4 py-2 text-xs uppercase tracking-wider rounded border {{ ($filters['status'] ?? 'pending') === 'pending' ? 'bg-[var(--color-gold-500)] text-black font-semibold border-[var(--color-gold-500)]' : 'border-zinc-800 text-zinc-400 hover:text-zinc-200' }}">
                    Pending ({{ $counts['pending'] }})
                </a>
                <a href="{{ route('admin.reviews.index') }}?status=approved" class="px-4 py-2 text-xs uppercase tracking-wider rounded border {{ ($filters['status'] ?? '') === 'approved' ? 'bg-emerald-600 text-white font-semibold border-emerald-600' : 'border-zinc-800 text-zinc-400 hover:text-zinc-200' }}">
                    Approved ({{ $counts['approved'] }})
                </a>
                <a href="{{ route('admin.reviews.index') }}?status=rejected" class="px-4 py-2 text-xs uppercase tracking-wider rounded border {{ ($filters['status'] ?? '') === 'rejected' ? 'bg-red-600 text-white font-semibold border-red-600' : 'border-zinc-800 text-zinc-400 hover:text-zinc-200' }}">
                    Rejected ({{ $counts['rejected'] }})
                </a>
                <a href="{{ route('admin.reviews.index') }}?reported=1" class="px-4 py-2 text-xs uppercase tracking-wider rounded border {{ !empty($filters['reported']) ? 'bg-amber-600 text-white font-semibold border-amber-600' : 'border-zinc-800 text-zinc-400 hover:text-zinc-200' }}">
                    Reported Flagged ({{ $counts['reported'] }})
                </a>
            </div>

            <form method="GET" action="{{ route('admin.reviews.index') }}" class="flex items-center space-x-2">
                <input type="hidden" name="status" value="{{ $filters['status'] ?? 'pending' }}">
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search reviews, users, fragrances..." class="bg-zinc-900 border border-zinc-700 text-zinc-200 text-xs rounded px-3 py-2 focus:border-[var(--color-gold-500)]">
                <button type="submit" class="btn-gold-sm text-xs px-3 py-2">Search</button>
            </form>
        </div>

        <!-- Bulk Action Form & Review List -->
        <form method="POST" action="{{ route('admin.reviews.bulk') }}" x-data="{ selected: [] }">
            @csrf
            
            <div class="flex items-center justify-between py-2 px-1 text-xs text-zinc-400 mb-4" x-show="selected.length > 0">
                <span><strong x-text="selected.length" class="text-[var(--color-gold-400)]"></strong> items selected</span>
                <div class="flex items-center space-x-2">
                    <button type="submit" name="action" value="approve" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white text-[10px] uppercase font-bold tracking-wider rounded">
                        Bulk Approve
                    </button>
                    <button type="submit" name="action" value="reject" class="px-3 py-1.5 bg-red-600 hover:bg-red-500 text-white text-[10px] uppercase font-bold tracking-wider rounded">
                        Bulk Reject
                    </button>
                </div>
            </div>

            <div class="space-y-4">
                @forelse ($reviews as $r)
                    <div class="card-luxury p-6 border border-zinc-800 space-y-4">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-4 border-b border-zinc-800">
                            <div class="flex items-center space-x-3">
                                <input type="checkbox" name="review_ids[]" value="{{ $r->id }}" x-model="selected" class="rounded bg-zinc-900 border-zinc-700 text-[var(--color-gold-500)] focus:ring-0">
                                <div>
                                    <h3 class="text-sm font-medium text-zinc-200">{{ $r->title }}</h3>
                                    <p class="text-xs text-zinc-400">
                                        By <strong class="text-[var(--color-gold-400)]">{{ $r->user->name }}</strong> for 
                                        <a href="{{ route('shop.products.show', $r->product->slug) }}" class="underline hover:text-white" target="_blank">{{ $r->product->name }}</a>
                                        • <span class="text-zinc-500">{{ $r->created_at->format('M d, Y H:i') }}</span>
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="flex items-center text-amber-400">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $r->rating ? 'fill-current' : 'text-zinc-700' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                                @if ($r->is_verified_purchase)
                                    <span class="px-2 py-0.5 text-[9px] uppercase tracking-wider rounded border border-emerald-500/40 bg-emerald-950/60 text-emerald-300">
                                        ✓ Verified Purchase
                                    </span>
                                @endif
                                <span class="px-2 py-0.5 text-[9px] uppercase tracking-wider rounded border border-zinc-700 bg-zinc-800 text-zinc-300">
                                    {{ $r->status->value ?? $r->status }}
                                </span>
                            </div>
                        </div>

                        <!-- Comment Text -->
                        <p class="text-xs text-zinc-300 leading-relaxed">{{ $r->comment }}</p>

                        <!-- Attached Images -->
                        @if ($r->images->isNotEmpty())
                            <div class="flex items-center gap-2 pt-2">
                                @foreach ($r->images as $img)
                                    <a href="{{ asset('storage/' . $img->image_path) }}" target="_blank" class="block w-14 h-14 rounded border border-zinc-700 overflow-hidden hover:border-[var(--color-gold-500)] transition">
                                        <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <!-- Reports details if flagged -->
                        @if ($r->reports->isNotEmpty())
                            <div class="p-3 bg-red-950/40 border border-red-500/30 rounded text-xs space-y-1">
                                <p class="text-red-400 font-semibold uppercase text-[10px] tracking-wider">User Reports ({{ $r->reports->count() }})</p>
                                @foreach ($r->reports as $rep)
                                    <p class="text-zinc-400 text-[11px]">• {{ $rep->user->name }}: <strong class="text-red-300">{{ $rep->reason->value ?? $rep->reason }}</strong> — {{ $rep->details ?? 'No details provided' }}</p>
                                @endforeach
                            </div>
                        @endif

                        <!-- Individual Action Bar -->
                        <div class="flex items-center justify-end space-x-3 pt-3 border-t border-zinc-800/80">
                            @if ($r->status->value !== 'approved')
                                <form method="POST" action="{{ route('admin.reviews.approve', $r->id) }}">
                                    @csrf
                                    <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs uppercase tracking-wider font-semibold rounded">
                                        Approve & Publish
                                    </button>
                                </form>
                            @endif

                            @if ($r->status->value !== 'rejected')
                                <div x-data="{ open: false }" class="inline-block">
                                    <button type="button" @click="open = true" class="px-4 py-1.5 bg-red-900/60 hover:bg-red-700 border border-red-500/40 text-red-200 text-xs uppercase tracking-wider font-semibold rounded">
                                        Reject
                                    </button>
                                    <div x-show="open" class="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4" x-cloak>
                                        <div class="card-luxury p-6 max-w-md w-full space-y-4 border border-zinc-700">
                                            <h4 class="text-sm text-[var(--color-gold-400)] font-medium uppercase tracking-wider">Reject Review #{{ $r->id }}</h4>
                                            <form method="POST" action="{{ route('admin.reviews.reject', $r->id) }}" class="space-y-4">
                                                @csrf
                                                <div>
                                                    <label class="block text-xs uppercase text-zinc-400 mb-1">Rejection Reason *</label>
                                                    <textarea name="reason" rows="3" required placeholder="Explain why this review was rejected..." class="w-full bg-zinc-900 border border-zinc-700 text-zinc-200 text-xs rounded p-2 focus:border-[var(--color-gold-500)]"></textarea>
                                                </div>
                                                <div class="flex justify-end space-x-2">
                                                    <button type="button" @click="open = false" class="px-3 py-1.5 border border-zinc-700 text-zinc-400 text-xs rounded">Cancel</button>
                                                    <button type="submit" class="px-4 py-1.5 bg-red-600 text-white text-xs uppercase font-bold rounded">Confirm Rejection</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                    </div>
                @empty
                    <div class="card-luxury p-12 text-center text-zinc-500 text-xs">
                        No reviews found for the selected moderation filter.
                    </div>
                @endforelse
            </div>
        </form>

        <!-- Pagination -->
        <div class="pt-4">
            {{ $reviews->appends(request()->query())->links() }}
        </div>

    </div>
</div>
@endsection
