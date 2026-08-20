@extends('layouts.admin')

@section('title', 'Add New Fragrance')
@section('heading', 'Add Fragrance')

@section('content')
<div class="space-y-8 min-w-0">
    
    {{-- ============================================================
         Header Concierge Banner
    ============================================================ --}}
    <div class="card-luxury p-6 sm:p-8 bg-gradient-to-r from-[var(--color-obsidian-900)] via-[var(--color-obsidian-950)] to-[var(--color-obsidian-900)] flex items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-[var(--color-gold-400)] hover:underline inline-flex items-center gap-1 mb-2 font-semibold">
                <span>&larr; Back to Fragrance Catalog</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-display font-light text-[var(--color-obsidian-100)] uppercase tracking-wide">
                Add New Luxury Fragrance
            </h1>
            <p class="text-xs text-[var(--color-obsidian-400)] tracking-wide mt-1">
                Configure product pricing, bespoke olfactory notes, size variants, and gallery media.
            </p>
        </div>
    </div>

    {{-- ============================================================
         Error Notification
    ============================================================ --}}
    @if($errors->any())
        <div class="card-luxury px-5 py-4 border-l-2 border-red-500 space-y-1">
            <div class="text-xs font-semibold text-red-400 tracking-wide uppercase">Please correct the following errors:</div>
            <ul class="list-disc list-inside text-xs text-red-300 space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ============================================================
         Main Product Creation Form
    ============================================================ --}}
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- Section 1: General Product Information -->
        <div class="card-luxury p-6 sm:p-8 space-y-6">
            <div class="border-b border-[rgba(212,160,23,0.12)] pb-4">
                <span class="text-[0.6rem] uppercase tracking-[0.3em] font-semibold text-[var(--color-gold-600)]">Step 1</span>
                <h2 class="text-lg font-display font-light uppercase text-[var(--color-obsidian-100)]">General Information</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Fragrance Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Oud Noir Supreme" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] placeholder-[var(--color-obsidian-500)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Master SKU *</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" required placeholder="e.g. WR-ONS-100" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] placeholder-[var(--color-obsidian-500)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Category *</label>
                    <select name="category_id" required class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Brand *</label>
                    <select name="brand_id" required class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                        <option value="">Select Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Publication Status *</label>
                    <select name="status" required class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Published on Storefront)</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Private Preview Only)</option>
                        <option value="hidden" {{ old('status') === 'hidden' ? 'selected' : '' }}>Hidden (Direct Link Only)</option>
                        <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Gender Focus</label>
                    <select name="gender" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                        <option value="unisex" {{ old('gender') === 'unisex' ? 'selected' : '' }}>Unisex</option>
                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Short Description</label>
                    <input type="text" name="short_description" value="{{ old('short_description') }}" placeholder="Brief luxury summary for catalog cards" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] placeholder-[var(--color-obsidian-500)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Full Description</label>
                    <textarea name="description" rows="4" placeholder="Detailed storytelling, origin, inspiration..." class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] placeholder-[var(--color-obsidian-500)] focus:border-[var(--color-gold-400)] focus:outline-none">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- Badges -->
            <div class="flex flex-wrap items-center gap-6 pt-3 border-t border-[rgba(212,160,23,0.1)]">
                <label class="inline-flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded border-gold/40 bg-zinc-900 text-gold focus:ring-gold cursor-pointer">
                    <span class="text-xs text-[var(--color-obsidian-300)] uppercase tracking-wider">Featured Fragrance</span>
                </label>
                <label class="inline-flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival') ? 'checked' : '' }} class="rounded border-gold/40 bg-zinc-900 text-gold focus:ring-gold cursor-pointer">
                    <span class="text-xs text-[var(--color-obsidian-300)] uppercase tracking-wider">New Arrival</span>
                </label>
                <label class="inline-flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller') ? 'checked' : '' }} class="rounded border-gold/40 bg-zinc-900 text-gold focus:ring-gold cursor-pointer">
                    <span class="text-xs text-[var(--color-obsidian-300)] uppercase tracking-wider">Best Seller</span>
                </label>
            </div>
        </div>

        <!-- Section 2: Pricing & Stock -->
        <div class="card-luxury p-6 sm:p-8 space-y-6">
            <div class="border-b border-[rgba(212,160,23,0.12)] pb-4">
                <span class="text-[0.6rem] uppercase tracking-[0.3em] font-semibold text-[var(--color-gold-600)]">Step 2</span>
                <h2 class="text-lg font-display font-light uppercase text-[var(--color-obsidian-100)]">Pricing & Base Inventory</h2>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Base Price (INR) *</label>
                    <input type="number" step="0.01" name="base_price" value="{{ old('base_price') }}" required placeholder="4999.00" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Sale Price (INR)</label>
                    <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price') }}" placeholder="4499.00" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Tax Rate (%) *</label>
                    <input type="number" step="0.01" min="0" max="100" name="tax_rate" id="tax_rate" value="{{ old('tax_rate', '18.00') }}" required list="tax_rates" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                    <datalist id="tax_rates">
                        <option value="0.00">0%</option>
                        <option value="5.00">5%</option>
                        <option value="12.00">12%</option>
                        <option value="18.00">18%</option>
                        <option value="28.00">28%</option>
                    </datalist>
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Initial Stock Quantity *</label>
                    <input type="number" name="stock" value="{{ old('stock', 25) }}" required min="0" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Section 3: Bespoke Olfactory Fragrance Profile -->
        <div class="card-luxury p-6 sm:p-8 space-y-6">
            <div class="border-b border-[rgba(212,160,23,0.12)] pb-4">
                <span class="text-[0.6rem] uppercase tracking-[0.3em] font-semibold text-[var(--color-gold-600)]">Step 3</span>
                <h2 class="text-lg font-display font-light uppercase text-[var(--color-obsidian-100)]">Bespoke Olfactory Profile</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Fragrance Family</label>
                    <input type="text" name="fragrance_family" value="{{ old('fragrance_family') }}" placeholder="e.g. Woody Oriental, Floral Amber" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Concentration</label>
                    <input type="text" name="concentration" value="{{ old('concentration') }}" placeholder="e.g. Extrait de Parfum (25%)" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Longevity</label>
                    <input type="text" name="longevity" value="{{ old('longevity') }}" placeholder="e.g. 12+ Hours" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Projection / Sillage</label>
                    <input type="text" name="projection" value="{{ old('projection') }}" placeholder="e.g. Enormous / Room Filling" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Best Occasion</label>
                    <input type="text" name="occasion" value="{{ old('occasion') }}" placeholder="e.g. Evening Gala, Special Occasions" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Country of Origin</label>
                    <input type="text" name="country_of_origin" value="{{ old('country_of_origin', 'Grasse, France') }}" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Top Notes</label>
                    <textarea name="top_notes" rows="2" placeholder="e.g. Bergamot, Italian Saffron, Cardamom" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">{{ old('top_notes') }}</textarea>
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Heart / Middle Notes</label>
                    <textarea name="heart_notes" rows="2" placeholder="e.g. Bulgarian Rose, Oud, Jasmine Sambac" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">{{ old('heart_notes') }}</textarea>
                </div>

                <div>
                    <label class="block text-[0.6rem] font-semibold uppercase tracking-[0.25em] text-[var(--color-gold-600)] mb-1.5">Base Notes</label>
                    <textarea name="base_notes" rows="2" placeholder="e.g. Ambergris, Bourbon Vanilla, Smoked Leather" class="w-full bg-[var(--color-obsidian-950)] border border-[rgba(212,160,23,0.2)] rounded-[2px] px-3.5 py-2 text-xs text-[var(--color-obsidian-200)] focus:border-[var(--color-gold-400)] focus:outline-none">{{ old('base_notes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Section 4: Photo Gallery Uploader -->
        <div class="card-luxury p-6 sm:p-8 space-y-6">
            <div class="border-b border-[rgba(212,160,23,0.12)] pb-4">
                <span class="text-[0.6rem] uppercase tracking-[0.3em] font-semibold text-[var(--color-gold-600)]">Step 4</span>
                <h2 class="text-lg font-display font-light uppercase text-[var(--color-obsidian-100)]">Product Media & Gallery Uploads</h2>
            </div>
            
            <div class="border border-dashed border-[rgba(212,160,23,0.3)] hover:border-[var(--color-gold-400)] rounded-[2px] p-8 text-center space-y-3 transition-colors bg-[var(--color-obsidian-950)]">
                <svg class="w-10 h-10 text-[var(--color-gold-500)] mx-auto opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <div class="text-xs text-[var(--color-obsidian-200)] uppercase tracking-wider font-semibold">Upload High-Resolution Fragrance Photos</div>
                <p class="text-[11px] text-[var(--color-obsidian-400)] max-w-lg mx-auto">Supports JPEG, PNG, WEBP up to 5MB (Max 10 images). Images are automatically optimized into Thumbnail, Medium, and Large sizes.</p>
                <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="block mx-auto text-xs text-[var(--color-gold-400)] file:mr-4 file:py-2 file:px-4 file:rounded-[2px] file:border-0 file:text-xs file:font-semibold file:bg-[rgba(212,160,23,0.12)] file:text-[var(--color-gold-400)] hover:file:bg-[rgba(212,160,23,0.25)]">
            </div>
        </div>

        <!-- Submit Controls -->
        <div class="flex items-center justify-end space-x-4 pt-4">
            <a href="{{ route('admin.products.index') }}" class="btn-ghost !py-2.5 !px-6 text-xs uppercase tracking-wider font-medium text-zinc-400">Cancel</a>
            <button type="submit" class="btn-gold !py-2.5 !px-8 text-xs uppercase tracking-wider font-semibold">Save Fragrance</button>
        </div>

    </form>
</div>
@endsection
