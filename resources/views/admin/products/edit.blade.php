@extends('layouts.admin')

@section('title', 'Edit Fragrance')
@section('heading', 'Edit Fragrance')

@section('content')
<div class="space-y-8 min-w-0">
    
    {{-- ============================================================
         Header Concierge Banner
    ============================================================ --}}
    <div class="card-luxury p-6 sm:p-8 bg-gradient-to-r from-[var(--color-obsidian-900)] via-[var(--color-obsidian-950)] to-[var(--color-obsidian-900)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-[var(--color-gold-400)] hover:underline inline-flex items-center gap-1 mb-2 font-semibold">
                <span>&larr; Back to Fragrance Catalog</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-display font-light text-[var(--color-obsidian-100)] uppercase tracking-wide">
                Edit Fragrance: <span class="text-gold-gradient font-normal">{{ $product->name }}</span>
            </h1>
            <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
                Master SKU: <span class="font-mono text-[var(--color-gold-400)]">{{ $product->sku }}</span> &bull; Last updated {{ $product->updated_at->diffForHumans() }}
            </p>
        </div>
        <div class="flex items-center space-x-3 shrink-0">
            <a href="{{ route('admin.products.preview', $product) }}" target="_blank" class="btn-ghost !py-2 !px-4 text-xs uppercase tracking-wider font-medium text-[var(--color-obsidian-300)] border border-zinc-700">
                Preview Store Page ↗
            </a>
        </div>
    </div>

    {{-- ============================================================
         Success Notification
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
         Photo Gallery Manager
    ============================================================ --}}
    <div class="card-luxury p-6 sm:p-8 space-y-6">
        <div class="border-b border-[rgba(212,160,23,0.12)] pb-3">
            <span class="text-[0.6rem] uppercase tracking-[0.3em] font-semibold text-[var(--color-gold-600)]">Asset Gallery</span>
            <h2 class="text-lg font-display font-light uppercase text-[var(--color-obsidian-100)]">Gallery Assets & Primary Image</h2>
        </div>
        
        <!-- Existing Images Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-4">
            @forelse($product->images->sortBy('sort_order') as $img)
                <div class="relative bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] p-2 group space-y-2">
                    <div class="w-full h-28 bg-black rounded-[2px] overflow-hidden relative">
                        <img src="{{ $img->medium_url }}" alt="Gallery Image" class="w-full h-full object-cover">
                        @if($img->is_primary)
                            <span class="absolute top-1 left-1 px-1.5 py-0.5 bg-[var(--color-gold-500)] text-black font-bold text-[9px] uppercase rounded-[2px]">Primary</span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between pt-1 text-[11px]">
                        @if(! $img->is_primary)
                            <form method="POST" action="{{ route('admin.products.images.primary', [$product, $img]) }}">
                                @csrf
                                <button type="submit" class="text-[var(--color-gold-400)] hover:underline text-[10px] uppercase tracking-wider font-semibold">Set Primary</button>
                            </form>
                        @else
                            <span class="text-[var(--color-obsidian-500)] text-[10px] uppercase">Default</span>
                        @endif

                        <form method="POST" action="{{ route('admin.products.images.destroy', $img) }}" onclick="return confirm('Delete photo?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:underline text-[10px] uppercase tracking-wider font-semibold">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-6 text-center text-xs text-[var(--color-obsidian-400)]">No photos uploaded for this fragrance yet.</div>
            @endforelse
        </div>

        <!-- Upload More Images Form -->
        <form method="POST" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data" class="pt-4 border-t border-[rgba(212,160,23,0.1)] flex flex-col sm:flex-row sm:items-center gap-3">
            @csrf
            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" required class="text-xs text-[var(--color-gold-400)] file:mr-4 file:py-2 file:px-4 file:rounded-[2px] file:border-0 file:text-xs file:font-semibold file:bg-[rgba(212,160,23,0.12)] file:text-[var(--color-gold-400)]">
            <button type="submit" class="btn-gold !py-2 !px-4 text-xs uppercase tracking-wider font-semibold">
                Upload & Optimize Photos
            </button>
        </form>
    </div>

    {{-- ============================================================
         Main Edit Form
    ============================================================ --}}
    <form method="POST" action="{{ route('admin.products.update', $product) }}" class="space-y-8">
        @csrf
        @method('PUT')

        <!-- Section 1: General Info -->
        <div class="card-luxury p-6 sm:p-8 space-y-6">
            <div class="border-b border-[rgba(212,160,23,0.12)] pb-4">
                <span class="text-[0.6rem] uppercase tracking-[0.3em] font-semibold text-[var(--color-gold-600)]">Section 1</span>
                <h2 class="text-lg font-display font-light uppercase text-[var(--color-obsidian-100)]">General Information</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Fragrance Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Master SKU *</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Category *</label>
                    <select name="category_id" required class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Brand *</label>
                    <select name="brand_id" required class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Publication Status *</label>
                    @php $currStatus = $product->status->value ?? $product->status; @endphp
                    <select name="status" required class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                        <option value="active" {{ old('status', $currStatus) === 'active' ? 'selected' : '' }}>Active (Published on Storefront)</option>
                        <option value="draft" {{ old('status', $currStatus) === 'draft' ? 'selected' : '' }}>Draft (Private Preview Only)</option>
                        <option value="hidden" {{ old('status', $currStatus) === 'hidden' ? 'selected' : '' }}>Hidden (Direct Link Only)</option>
                        <option value="archived" {{ old('status', $currStatus) === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Gender Focus</label>
                    <select name="gender" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                        <option value="unisex" {{ old('gender', $product->gender) === 'unisex' ? 'selected' : '' }}>Unisex</option>
                        <option value="male" {{ old('gender', $product->gender) === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $product->gender) === 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Short Description</label>
                    <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Full Story & Description</label>
                    <textarea name="description" rows="4" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <!-- Badges -->
            <div class="flex flex-wrap items-center gap-6 pt-3 border-t border-[rgba(212,160,23,0.1)]">
                <label class="inline-flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded border-gold/40 bg-zinc-900 text-gold focus:ring-gold cursor-pointer">
                    <span class="text-xs text-[var(--color-obsidian-300)] uppercase tracking-wider">Featured Fragrance</span>
                </label>
                <label class="inline-flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival', $product->is_new_arrival) ? 'checked' : '' }} class="rounded border-gold/40 bg-zinc-900 text-gold focus:ring-gold cursor-pointer">
                    <span class="text-xs text-[var(--color-obsidian-300)] uppercase tracking-wider">New Arrival</span>
                </label>
                <label class="inline-flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }} class="rounded border-gold/40 bg-zinc-900 text-gold focus:ring-gold cursor-pointer">
                    <span class="text-xs text-[var(--color-obsidian-300)] uppercase tracking-wider">Best Seller</span>
                </label>
            </div>
        </div>

        <!-- Section 2: Pricing & Inventory -->
        <div class="card-luxury p-6 sm:p-8 space-y-6">
            <div class="border-b border-[rgba(212,160,23,0.12)] pb-4">
                <span class="text-[0.6rem] uppercase tracking-[0.3em] font-semibold text-[var(--color-gold-600)]">Section 2</span>
                <h2 class="text-lg font-display font-light uppercase text-[var(--color-obsidian-100)]">Pricing & Inventory</h2>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Base Price (INR) *</label>
                    <input type="number" step="0.01" name="base_price" value="{{ old('base_price', $product->base_price) }}" required class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Sale Price (INR)</label>
                    <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Tax Rate (%) *</label>
                    <input type="number" step="0.01" min="0" max="100" name="tax_rate" id="tax_rate" value="{{ old('tax_rate', $product->tax_rate) }}" required list="tax_rates" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                    <datalist id="tax_rates">
                        <option value="0.00">0%</option>
                        <option value="5.00">5%</option>
                        <option value="12.00">12%</option>
                        <option value="18.00">18%</option>
                        <option value="28.00">28%</option>
                    </datalist>
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Stock Quantity *</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Section 3: Olfactory Notes & Profile -->
        <div class="card-luxury p-6 sm:p-8 space-y-6">
            <div class="border-b border-[rgba(212,160,23,0.12)] pb-4">
                <span class="text-[0.6rem] uppercase tracking-[0.3em] font-semibold text-[var(--color-gold-600)]">Section 3</span>
                <h2 class="text-lg font-display font-light uppercase text-[var(--color-obsidian-100)]">Bespoke Olfactory Profile</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Fragrance Family</label>
                    <input type="text" name="fragrance_family" value="{{ old('fragrance_family', $product->fragrance_family) }}" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Concentration</label>
                    <input type="text" name="concentration" value="{{ old('concentration', $product->concentration) }}" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Longevity</label>
                    <input type="text" name="longevity" value="{{ old('longevity', $product->longevity) }}" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Projection</label>
                    <input type="text" name="projection" value="{{ old('projection', $product->projection) }}" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Occasion</label>
                    <input type="text" name="occasion" value="{{ old('occasion', $product->occasion) }}" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Country of Origin</label>
                    <input type="text" name="country_of_origin" value="{{ old('country_of_origin', $product->country_of_origin) }}" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Top Notes</label>
                    <textarea name="top_notes" rows="2" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">{{ old('top_notes', $product->top_notes) }}</textarea>
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Heart Notes</label>
                    <textarea name="heart_notes" rows="2" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">{{ old('heart_notes', $product->heart_notes) }}</textarea>
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Base Notes</label>
                    <textarea name="base_notes" rows="2" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">{{ old('base_notes', $product->base_notes) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Submit Controls -->
        <div class="flex items-center justify-end space-x-4 pt-4">
            <a href="{{ route('admin.products.index') }}" class="btn-ghost !py-2.5 !px-6 text-xs uppercase tracking-wider font-medium text-zinc-400">Cancel</a>
            <button type="submit" class="btn-gold !py-2.5 !px-8 text-xs uppercase tracking-wider font-semibold">Update Fragrance</button>
        </div>

    </form>
</div>
@endsection
