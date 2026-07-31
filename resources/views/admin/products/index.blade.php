@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#0d0d0d] text-amber-100/90 py-10 px-4 sm:px-6 lg:px-8 font-sans" x-data="adminProductList()">
    <div class="max-w-7xl mx-auto space-y-8">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-amber-500/20 pb-6 gap-4">
            <div>
                <h1 class="text-3xl font-serif font-bold text-amber-400 tracking-wide">Fragrance Catalog Management</h1>
                <p class="text-sm text-amber-200/60 mt-1">Manage luxury fragrances, size variants, olfactory profiles, and gallery assets.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-black font-semibold text-sm rounded-lg shadow-lg shadow-amber-500/10 transition duration-200 flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Add New Fragrance</span>
                </a>
            </div>
        </div>

        <!-- Alert Notifications -->
        @if(session('success'))
            <div class="bg-amber-500/10 border border-amber-500/30 text-amber-300 px-4 py-3 rounded-lg text-sm flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Filter & Search Bar -->
        <div class="bg-[#141414] border border-amber-500/20 rounded-xl p-5 shadow-2xl space-y-4">
            <form method="GET" action="{{ route('admin.products.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    
                    <!-- Search input -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-amber-200/60 uppercase tracking-wider mb-1">Search Catalog</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, SKU, brand..." class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 placeholder-amber-200/30 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 focus:outline-none">
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label class="block text-xs font-medium text-amber-200/60 uppercase tracking-wider mb-1">Status</label>
                        <select name="status" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 focus:outline-none">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}>Hidden</option>
                            <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label class="block text-xs font-medium text-amber-200/60 uppercase tracking-wider mb-1">Category</label>
                        <select name="category_id" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 focus:outline-none">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Brand Filter -->
                    <div>
                        <label class="block text-xs font-medium text-amber-200/60 uppercase tracking-wider mb-1">Brand</label>
                        <select name="brand_id" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 focus:outline-none">
                            <option value="">All Brands</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Stock Filter -->
                    <div>
                        <label class="block text-xs font-medium text-amber-200/60 uppercase tracking-wider mb-1">Stock Level</label>
                        <select name="stock_status" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 focus:outline-none">
                            <option value="">All Levels</option>
                            <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Low Stock (≤5)</option>
                            <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Out of Stock (0)</option>
                        </select>
                    </div>

                </div>

                <div class="flex items-center justify-between pt-2 border-t border-amber-500/10">
                    <div class="flex items-center space-x-3">
                        <button type="submit" class="px-4 py-2 bg-amber-500/20 hover:bg-amber-500/30 border border-amber-500/40 text-amber-300 text-xs font-semibold rounded-lg transition duration-200">
                            Apply Filters
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-amber-200/60 text-xs font-semibold rounded-lg transition duration-200">
                            Reset Filters
                        </a>
                    </div>
                    <div>
                        <select name="trashed" onchange="this.form.submit()" class="bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-1.5 text-xs text-amber-100 focus:outline-none">
                            <option value="">View Active Records</option>
                            <option value="only" {{ request('trashed') === 'only' ? 'selected' : '' }}>View Soft-Deleted Trashed</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <!-- Bulk Action Form -->
        <form method="POST" action="{{ route('admin.products.bulk_action') }}" id="bulkForm">
            @csrf
            <div class="bg-[#141414] border border-amber-500/20 rounded-xl overflow-hidden shadow-2xl">
                
                <!-- Bulk Actions Toolbar -->
                <div class="p-4 bg-[#181818] border-b border-amber-500/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" @click="toggleSelectAll()" x-model="selectAll" class="rounded border-amber-500/40 bg-zinc-900 text-amber-500 focus:ring-amber-500">
                        <span class="text-xs text-amber-200/60">Select All (<span x-text="selectedIds.length"></span> selected)</span>
                    </div>
                    <div class="flex items-center space-x-2" x-show="selectedIds.length > 0">
                        <select name="action" x-model="bulkActionType" class="bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-1.5 text-xs text-amber-100 focus:outline-none">
                            <option value="">Select Bulk Action</option>
                            <option value="activate">Bulk Activate</option>
                            <option value="deactivate">Bulk Deactivate / Hide</option>
                            <option value="draft">Bulk Set to Draft</option>
                            <option value="delete">Bulk Soft Delete</option>
                            @if(request('trashed') === 'only')
                                <option value="restore">Bulk Restore</option>
                            @endif
                        </select>
                        <button type="button" @click="submitBulk()" class="px-3 py-1.5 bg-amber-500 text-black font-semibold text-xs rounded-lg hover:bg-amber-400 transition">
                            Apply to Selected
                        </button>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="bg-[#181818] border-b border-amber-500/20 text-amber-300/70 text-xs uppercase tracking-wider">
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
                        <tbody class="divide-y divide-amber-500/10">
                            @forelse($products as $product)
                                <tr class="hover:bg-amber-500/5 transition">
                                    <td class="p-4">
                                        <input type="checkbox" name="ids[]" value="{{ $product->id }}" x-model="selectedIds" class="rounded border-amber-500/40 bg-zinc-900 text-amber-500 focus:ring-amber-500">
                                    </td>
                                    <td class="p-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-12 h-12 rounded-lg bg-zinc-800 border border-amber-500/20 overflow-hidden flex-shrink-0">
                                                @if($product->primary_image)
                                                    <img src="{{ $product->primary_image->thumbnail_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-amber-500/40 text-xs font-serif">WeRush</div>
                                                @endif
                                            </div>
                                            <div>
                                                <a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-amber-100 hover:text-amber-400 transition">
                                                    {{ $product->name }}
                                                </a>
                                                <div class="flex items-center space-x-2 mt-0.5">
                                                    @if($product->is_featured)
                                                        <span class="px-1.5 py-0.5 bg-amber-500/20 text-amber-300 text-[10px] uppercase font-bold rounded">Featured</span>
                                                    @endif
                                                    @if($product->is_best_seller)
                                                        <span class="px-1.5 py-0.5 bg-yellow-500/20 text-yellow-300 text-[10px] uppercase font-bold rounded">Best Seller</span>
                                                    @endif
                                                    @if($product->is_new_arrival)
                                                        <span class="px-1.5 py-0.5 bg-emerald-500/20 text-emerald-300 text-[10px] uppercase font-bold rounded">New</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div class="text-xs font-mono text-amber-200/80">{{ $product->sku }}</div>
                                        <div class="text-xs text-amber-200/50">{{ $product->brand?->name ?? 'Unbranded' }}</div>
                                    </td>
                                    <td class="p-4 text-xs text-amber-200/70">
                                        {{ $product->category?->name ?? 'Uncategorized' }}
                                    </td>
                                    <td class="p-4">
                                        <div class="font-semibold text-amber-300">${{ number_format((float)$product->base_price, 2) }}</div>
                                        @if($product->sale_price)
                                            <div class="text-xs text-emerald-400 font-semibold">${{ number_format((float)$product->sale_price, 2) }} Sale</div>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        <div class="flex items-center space-x-2">
                                            <span class="font-semibold text-xs px-2.5 py-1 rounded-full {{ $product->stock <= 0 ? 'bg-red-500/20 text-red-400 border border-red-500/30' : ($product->stock <= 5 ? 'bg-amber-500/20 text-amber-300 border border-amber-500/30' : 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30') }}">
                                                {{ $product->stock }} units
                                            </span>
                                            <button type="button" @click="openStockModal({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->stock }})" class="text-amber-500 hover:text-amber-300 text-xs underline">
                                                Edit
                                            </button>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        @php
                                            $statusVal = $product->status->value ?? $product->status;
                                            $statusBadge = match($statusVal) {
                                                'active' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
                                                'draft' => 'bg-zinc-800 text-zinc-400 border-zinc-700',
                                                'hidden' => 'bg-amber-500/20 text-amber-400 border-amber-500/40',
                                                'archived' => 'bg-red-500/20 text-red-400 border-red-500/40',
                                                default => 'bg-zinc-800 text-zinc-300 border-zinc-700',
                                            };
                                        @endphp
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusBadge }}">
                                            {{ ucfirst($statusVal) }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right space-x-2">
                                        <a href="{{ route('admin.products.preview', $product) }}" target="_blank" class="px-2.5 py-1 bg-zinc-800 hover:bg-zinc-700 text-amber-200/80 text-xs rounded transition inline-block">
                                            Preview
                                        </a>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="px-2.5 py-1 bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 text-xs rounded border border-amber-500/40 transition inline-block">
                                            Edit
                                        </a>
                                        @if($product->trashed())
                                            <button type="submit" form="restore-form-{{ $product->id }}" class="px-2.5 py-1 bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 text-xs rounded border border-emerald-500/40 transition">
                                                Restore
                                            </button>
                                        @else
                                            <button type="submit" form="delete-form-{{ $product->id }}" onclick="return confirm('Soft delete this fragrance?')" class="px-2.5 py-1 bg-red-500/20 hover:bg-red-500/30 text-red-400 text-xs rounded border border-red-500/40 transition">
                                                Delete
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-8 text-center text-amber-200/50">
                                        No fragrances found matching your catalog filter criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="p-4 border-t border-amber-500/10">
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

        <!-- Quick Stock Modal -->
        <div x-show="showStockModal" x-cloak class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
            <div class="bg-[#141414] border border-amber-500/30 rounded-xl p-6 w-full max-w-md space-y-4 shadow-2xl">
                <h3 class="text-lg font-serif font-bold text-amber-400">Inline Quick Stock Adjustment</h3>
                <p class="text-xs text-amber-200/60" x-text="stockModalProductName"></p>

                <form :action="'/admin/products/' + stockModalProductId + '/stock-adjust'" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs uppercase text-amber-200/60 mb-1">New Stock Quantity</label>
                        <input type="number" name="new_stock" x-model="stockModalQty" min="0" required class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:outline-none focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block text-xs uppercase text-amber-200/60 mb-1">Adjustment Reason</label>
                        <input type="text" name="reason" value="Quick admin inventory adjustment" required class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:outline-none focus:border-amber-400">
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-2">
                        <button type="button" @click="showStockModal = false" class="px-4 py-2 bg-zinc-800 text-amber-200/60 text-xs rounded-lg">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-amber-500 text-black font-semibold text-xs rounded-lg hover:bg-amber-400">Save Stock</button>
                    </div>
                </form>
            </div>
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
    }
}
</script>
@endsection
