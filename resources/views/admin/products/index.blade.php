@extends('layouts.admin')

@section('title', 'Fragrance Catalog Management')
@section('heading', 'Catalog Management')

@section('content')
<div class="space-y-8 min-w-0" x-data="adminProductList()">
    
    {{-- ============================================================
         Header Concierge Banner
    ============================================================ --}}
    <div class="card-luxury p-6 sm:p-8 bg-gradient-to-r from-[var(--color-obsidian-900)] via-[var(--color-obsidian-950)] to-[var(--color-obsidian-900)] flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="text-[0.6rem] tracking-[0.3em] uppercase text-[var(--color-gold-500)] font-semibold block mb-1">
                Catalogue Control Panel
            </span>
            <h1 class="text-2xl sm:text-3xl font-display font-light text-[var(--color-obsidian-100)] uppercase tracking-wide">
                Fragrance Catalog Management
            </h1>
            <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
                Manage luxury fragrances, size variants, olfactory profiles, and gallery assets.
            </p>
        </div>
        <div class="flex items-center space-x-3 shrink-0">
            <a href="{{ route('admin.products.create') }}" class="btn-gold !py-2.5 !px-5 text-xs uppercase tracking-wider font-semibold flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ Add New Fragrance</span>
            </a>
        </div>
    </div>

    {{-- ============================================================
         Alert Notifications
    ============================================================ --}}
    @if(session('success'))
        <div class="card-luxury px-5 py-3 border-l-2 border-[var(--color-gold-500)] flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <svg class="w-4 h-4 text-[var(--color-gold-400)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span class="text-xs tracking-wider text-[var(--color-gold-400)]">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- ============================================================
         Filter & Search Bar
    ============================================================ --}}
    <div class="card-luxury p-5 sm:p-6 space-y-4">
        <form method="GET" action="{{ route('admin.products.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-6 gap-4">
                
                <!-- Search input -->
                <div class="md:col-span-2">
                    <label class="block text-[0.6rem] font-semibold text-[var(--color-gold-600)] uppercase tracking-[0.25em] mb-1.5">Search Catalog</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, SKU, brand..." class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] placeholder-[var(--color-obsidian-500)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-[0.6rem] font-semibold text-[var(--color-gold-600)] uppercase tracking-[0.25em] mb-1.5">Status</label>
                    <select name="status" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}>Hidden</option>
                        <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>

                <!-- Category Filter -->
                <div>
                    <label class="block text-[0.6rem] font-semibold text-[var(--color-gold-600)] uppercase tracking-[0.25em] mb-1.5">Category</label>
                    <select name="category_id" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Brand Filter -->
                <div>
                    <label class="block text-[0.6rem] font-semibold text-[var(--color-gold-600)] uppercase tracking-[0.25em] mb-1.5">Brand</label>
                    <select name="brand_id" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                        <option value="">All Brands</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Stock Filter -->
                <div>
                    <label class="block text-[0.6rem] font-semibold text-[var(--color-gold-600)] uppercase tracking-[0.25em] mb-1.5">Stock Level</label>
                    <select name="stock_status" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                        <option value="">All Levels</option>
                        <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Low Stock (≤5)</option>
                        <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Out of Stock (0)</option>
                    </select>
                </div>

            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-[rgba(212,160,23,0.1)]">
                <div class="flex items-center space-x-3">
                    <button type="submit" class="btn-gold !py-1.5 !px-4 text-[0.65rem] uppercase tracking-wider font-semibold">
                        Apply Filters
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn-ghost !py-1.5 !px-4 text-[0.65rem] uppercase tracking-wider font-medium text-zinc-400">
                        Reset Filters
                    </a>
                </div>
                <div>
                    <select name="trashed" onchange="this.form.submit()" class="bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3 py-1.5 text-xs text-[var(--color-obsidian-300)] focus:outline-none">
                        <option value="">View Active Records</option>
                        <option value="only" {{ request('trashed') === 'only' ? 'selected' : '' }}>View Soft-Deleted Trashed</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    {{-- ============================================================
         Bulk Action Form & Product Table
    ============================================================ --}}
    <form method="POST" action="{{ route('admin.products.bulk_action') }}" id="bulkForm">
        @csrf
        <div class="card-luxury overflow-hidden">
            
            <!-- Bulk Actions Toolbar -->
            <div class="p-4 bg-[var(--color-obsidian-900)] border-b border-[rgba(212,160,23,0.12)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center space-x-3">
                    <input type="checkbox" @click="toggleSelectAll()" x-model="selectAll" class="rounded border-gold/40 bg-zinc-900 text-gold focus:ring-gold cursor-pointer">
                    <span class="text-xs text-[var(--color-obsidian-300)] tracking-wide">Select All (<span x-text="selectedIds.length" class="text-[var(--color-gold-400)] font-semibold"></span> selected)</span>
                </div>
                <div class="flex items-center space-x-2" x-show="selectedIds.length > 0">
                    <select name="action" x-model="bulkActionType" class="bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.25)] rounded-[2px] px-3 py-1.5 text-xs text-[var(--color-obsidian-200)] focus:outline-none">
                        <option value="">Select Bulk Action</option>
                        <option value="activate">Bulk Activate</option>
                        <option value="deactivate">Bulk Deactivate / Hide</option>
                        <option value="draft">Bulk Set to Draft</option>
                        <option value="delete">Bulk Soft Delete</option>
                        @if(request('trashed') === 'only')
                            <option value="restore">Bulk Restore</option>
                        @endif
                    </select>
                    <button type="button" @click="submitBulk()" class="btn-gold !py-1.5 !px-3 text-[0.65rem] uppercase tracking-wider font-semibold">
                        Apply to Selected
                    </button>
                </div>
            </div>

            <!-- Data Table -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-xs font-light">
                    <thead>
                        <tr class="bg-[var(--color-obsidian-900)] border-b border-[rgba(212,160,23,0.12)] text-[0.6rem] uppercase tracking-[0.25em] font-semibold text-[var(--color-gold-600)]">
                            <th class="p-4 w-10"></th>
                            <th class="p-4">Product</th>
                            <th class="p-4">SKU / Brand</th>
                            <th class="p-4">Category</th>
                            <th class="p-4">Price</th>
                            <th class="p-4">Stock</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[rgba(212,160,23,0.06)]">
                        @forelse($products as $product)
                            <tr class="hover:bg-zinc-900/40 transition-colors">
                                <td class="p-4">
                                    <input type="checkbox" name="ids[]" value="{{ $product->id }}" x-model="selectedIds" class="rounded border-gold/40 bg-zinc-900 text-gold focus:ring-gold cursor-pointer">
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 rounded-[2px] bg-zinc-900 border border-[rgba(212,160,23,0.2)] overflow-hidden shrink-0">
                                            @if($product->primary_image)
                                                <img src="{{ $product->primary_image->thumbnail_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-[var(--color-gold-600)] text-[10px] font-display">WeRush</div>
                                            @endif
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.products.edit', $product) }}" class="font-display font-light text-sm text-[var(--color-obsidian-100)] hover:text-[var(--color-gold-400)] transition-colors">
                                                {{ $product->name }}
                                            </a>
                                            <div class="flex items-center space-x-2 mt-1">
                                                @if($product->is_featured)
                                                    <span class="px-1.5 py-0.5 bg-[rgba(212,160,23,0.12)] text-[var(--color-gold-400)] border border-[rgba(212,160,23,0.25)] text-[9px] uppercase tracking-wider font-semibold rounded-[2px]">Featured</span>
                                                @endif
                                                @if($product->is_best_seller)
                                                    <span class="px-1.5 py-0.5 bg-amber-950/40 text-amber-400 border border-amber-500/20 text-[9px] uppercase tracking-wider font-semibold rounded-[2px]">Best Seller</span>
                                                @endif
                                                @if($product->is_new_arrival)
                                                    <span class="px-1.5 py-0.5 bg-emerald-950/40 text-emerald-400 border border-emerald-500/20 text-[9px] uppercase tracking-wider font-semibold rounded-[2px]">New</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <div class="font-mono text-xs text-[var(--color-gold-500)]">{{ $product->sku }}</div>
                                    <div class="text-xs text-[var(--color-obsidian-400)] mt-0.5">{{ $product->brand?->name ?? 'House Exclusive' }}</div>
                                </td>
                                <td class="p-4 text-xs text-[var(--color-obsidian-300)]">
                                    {{ $product->category?->name ?? 'Uncategorized' }}
                                </td>
                                <td class="p-4">
                                    <div class="font-medium text-xs text-[var(--color-gold-300)]">₹{{ number_format((float)$product->base_price) }}</div>
                                    @if($product->sale_price)
                                        <div class="text-[10px] text-emerald-400 font-medium mt-0.5">₹{{ number_format((float)$product->sale_price) }} Offer</div>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center space-x-2">
                                        <span class="font-semibold text-[10px] tracking-wider uppercase px-2 py-0.5 rounded-[2px] {{ $product->stock <= 0 ? 'bg-red-950/40 text-red-400 border border-red-500/20' : ($product->stock <= 5 ? 'bg-amber-950/40 text-amber-400 border border-amber-500/20' : 'bg-emerald-950/40 text-emerald-400 border border-emerald-500/20') }}">
                                            {{ $product->stock }} Left
                                        </span>
                                        <button type="button" @click="openStockModal({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->stock }})" class="text-[var(--color-gold-400)] hover:underline text-[10px] uppercase tracking-wider font-semibold">
                                            Edit
                                        </button>
                                    </div>
                                </td>
                                <td class="p-4">
                                    @php
                                        $statusVal = $product->status->value ?? $product->status;
                                        $statusBadge = match($statusVal) {
                                            'active' => 'bg-emerald-950/40 text-emerald-400 border-emerald-500/20',
                                            'draft' => 'bg-zinc-900 text-zinc-400 border-zinc-700',
                                            'hidden' => 'bg-amber-950/40 text-amber-400 border-amber-500/20',
                                            'archived' => 'bg-red-950/40 text-red-400 border-red-500/20',
                                            default => 'bg-zinc-900 text-zinc-300 border-zinc-700',
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 text-[10px] uppercase font-semibold tracking-wider rounded-[2px] border {{ $statusBadge }}">
                                        {{ ucfirst($statusVal) }}
                                    </span>
                                </td>
                                <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('admin.products.preview', $product) }}" target="_blank" class="px-2.5 py-1 bg-zinc-900 hover:bg-zinc-800 text-[var(--color-obsidian-300)] text-[10px] uppercase tracking-wider rounded-[2px] border border-zinc-700 transition inline-block">
                                        Preview ↗
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="px-2.5 py-1 bg-[rgba(212,160,23,0.1)] hover:bg-[rgba(212,160,23,0.2)] text-[var(--color-gold-400)] text-[10px] uppercase tracking-wider rounded-[2px] border border-[rgba(212,160,23,0.3)] transition inline-block font-semibold">
                                        Edit
                                    </a>
                                    @if($product->trashed())
                                        <button type="submit" form="restore-form-{{ $product->id }}" class="px-2.5 py-1 bg-emerald-950/40 hover:bg-emerald-900/50 text-emerald-400 text-[10px] uppercase tracking-wider rounded-[2px] border border-emerald-500/20 transition">
                                            Restore
                                        </button>
                                    @else
                                        <button type="submit" form="delete-form-{{ $product->id }}" onclick="return confirm('Soft delete this fragrance?')" class="px-2.5 py-1 bg-red-950/40 hover:bg-red-900/50 text-red-400 text-[10px] uppercase tracking-wider rounded-[2px] border border-red-500/20 transition">
                                            Delete
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-[var(--color-obsidian-400)]">
                                    No fragrances found matching your catalog filter criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-[rgba(212,160,23,0.12)]">
                {{ $products->links() }}
            </div>
        </div>
    </form>

    <!-- Forms for Delete/Restore -->
    @foreach($products as $product)
        @if($product->trashed())
            <form id="restore-form-{{ $product->id }}" method="POST" action="{{ route('admin.products.restore', $product) }}" class="hidden">@csrf</form>
        @else
            <form id="delete-form-{{ $product->id }}" method="POST" action="{{ route('admin.products.destroy', $product) }}" class="hidden">@csrf @method('DELETE')</form>
        @endif
    @endforeach

    {{-- ============================================================
         Quick Stock Modal Dialog
    ============================================================ --}}
    <div x-show="showStockModal" x-cloak class="fixed inset-0 bg-black/80 backdrop-blur-md z-50 flex items-center justify-center p-4">
        <div class="card-luxury p-6 w-full max-w-md space-y-5 shadow-2xl border border-[rgba(212,160,23,0.3)]">
            <div>
                <span class="text-[0.6rem] tracking-[0.25em] uppercase text-[var(--color-gold-600)] font-semibold block mb-1">
                    Quick Inventory Override
                </span>
                <h3 class="text-xl font-display font-light text-[var(--color-obsidian-100)] uppercase">
                    Adjust Stock Level
                </h3>
                <p class="text-xs text-[var(--color-gold-400)] mt-1 font-medium" x-text="stockModalProductName"></p>
            </div>

            <form :action="'/admin/products/' + stockModalProductId + '/stock-adjust'" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[0.6rem] uppercase tracking-[0.25em] font-semibold text-[var(--color-gold-600)] mb-1.5">New Stock Quantity</label>
                    <input type="number" name="new_stock" x-model="stockModalQty" min="0" required class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.25)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-100)] focus:outline-none focus:border-[var(--color-gold-400)]">
                </div>
                <div>
                    <label class="block text-[0.6rem] uppercase tracking-[0.25em] font-semibold text-[var(--color-gold-600)] mb-1.5">Adjustment Reason</label>
                    <input type="text" name="reason" value="Quick admin inventory adjustment" required class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.25)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-100)] focus:outline-none focus:border-[var(--color-gold-400)]">
                </div>

                <div class="flex items-center justify-end space-x-3 pt-3 border-t border-[rgba(212,160,23,0.1)]">
                    <button type="button" @click="showStockModal = false" class="btn-ghost !py-2 !px-4 text-[0.65rem] uppercase tracking-wider font-medium text-zinc-400">Cancel</button>
                    <button type="submit" class="btn-gold !py-2 !px-4 text-[0.65rem] uppercase tracking-wider font-semibold">Save Stock</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function adminProductList() {
    return {
        selectedIds: [],
        selectAll: false,
        bulkActionType: '',
        showStockModal: false,
        stockModalProductId: null,
        stockModalProductName: '',
        stockModalQty: 0,

        toggleSelectAll() {
            if (!this.selectAll) {
                this.selectedIds = [@js($products->pluck('id')->all())];
            } else {
                this.selectedIds = [];
            }
        },

        submitBulk() {
            if (!this.bulkActionType || this.selectedIds.length === 0) return;
            if (confirm('Apply bulk action to selected items?')) {
                document.getElementById('bulkForm').submit();
            }
        },

        openStockModal(id, name, qty) {
            this.stockModalProductId = id;
            this.stockModalProductName = name;
            this.stockModalQty = qty;
            this.showStockModal = true;
        }
    };
}
</script>
@endsection
