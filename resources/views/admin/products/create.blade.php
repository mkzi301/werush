@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#0d0d0d] text-amber-100/90 py-10 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-5xl mx-auto space-y-8">
        
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-amber-500/20 pb-6">
            <div>
                <a href="{{ route('admin.products.index') }}" class="text-xs text-amber-500 hover:underline flex items-center space-x-1 mb-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Back to Catalog</span>
                </a>
                <h1 class="text-3xl font-serif font-bold text-amber-400">Add New Luxury Fragrance</h1>
                <p class="text-sm text-amber-200/60 mt-1">Configure product pricing, bespoke olfactory notes, size variants, and gallery media.</p>
            </div>
        </div>

        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-300 px-4 py-3 rounded-lg text-sm space-y-1">
                <div class="font-bold">Please correct the following errors:</div>
                <ul class="list-disc list-inside text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- Section 1: General Product Information -->
            <div class="bg-[#141414] border border-amber-500/20 rounded-xl p-6 shadow-2xl space-y-6">
                <h2 class="text-lg font-serif font-bold text-amber-400 border-b border-amber-500/10 pb-3">1. General Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Fragrance Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Oud Noir Supreme" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Master SKU *</label>
                        <input type="text" name="sku" value="{{ old('sku') }}" required placeholder="e.g. WR-ONS-100" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Category *</label>
                        <select name="category_id" required class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Brand *</label>
                        <select name="brand_id" required class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Publication Status *</label>
                        <select name="status" required class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Published on Storefront)</option>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Private Preview Only)</option>
                            <option value="hidden" {{ old('status') === 'hidden' ? 'selected' : '' }}>Hidden (Direct Link Only)</option>
                            <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Gender Focus</label>
                        <select name="gender" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                            <option value="unisex" {{ old('gender') === 'unisex' ? 'selected' : '' }}>Unisex</option>
                            <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Short Description</label>
                        <input type="text" name="short_description" value="{{ old('short_description') }}" placeholder="Brief luxury summary for catalog cards" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Full Description</label>
                        <textarea name="description" rows="4" placeholder="Detailed storytelling, origin, inspiration..." class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Badges -->
                <div class="flex items-center space-x-6 pt-2 border-t border-amber-500/10">
                    <label class="inline-flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded border-amber-500/40 bg-zinc-900 text-amber-500">
                        <span class="text-xs text-amber-200/80 uppercase">Featured Fragrance</span>
                    </label>
                    <label class="inline-flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival') ? 'checked' : '' }} class="rounded border-amber-500/40 bg-zinc-900 text-amber-500">
                        <span class="text-xs text-amber-200/80 uppercase">New Arrival</span>
                    </label>
                    <label class="inline-flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller') ? 'checked' : '' }} class="rounded border-amber-500/40 bg-zinc-900 text-amber-500">
                        <span class="text-xs text-amber-200/80 uppercase">Best Seller</span>
                    </label>
                </div>
            </div>

            <!-- Section 2: Pricing & Stock -->
            <div class="bg-[#141414] border border-amber-500/20 rounded-xl p-6 shadow-2xl space-y-6">
                <h2 class="text-lg font-serif font-bold text-amber-400 border-b border-amber-500/10 pb-3">2. Pricing & Base Inventory</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Base Price ($) *</label>
                        <input type="number" step="0.01" name="base_price" value="{{ old('base_price') }}" required placeholder="250.00" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Sale Price ($)</label>
                        <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price') }}" placeholder="215.00" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Initial Stock Quantity *</label>
                        <input type="number" name="stock" value="{{ old('stock', 25) }}" required min="0" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Section 3: Bespoke Olfactory Fragrance Profile -->
            <div class="bg-[#141414] border border-amber-500/20 rounded-xl p-6 shadow-2xl space-y-6">
                <h2 class="text-lg font-serif font-bold text-amber-400 border-b border-amber-500/10 pb-3">3. Bespoke Olfactory Profile</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Fragrance Family</label>
                        <input type="text" name="fragrance_family" value="{{ old('fragrance_family') }}" placeholder="e.g. Woody Oriental, Floral Amber" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Concentration</label>
                        <input type="text" name="concentration" value="{{ old('concentration') }}" placeholder="e.g. Extrait de Parfum (25%)" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Longevity</label>
                        <input type="text" name="longevity" value="{{ old('longevity') }}" placeholder="e.g. 12+ Hours" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Projection / Sillage</label>
                        <input type="text" name="projection" value="{{ old('projection') }}" placeholder="e.g. Enormous / Room Filling" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Best Occasion</label>
                        <input type="text" name="occasion" value="{{ old('occasion') }}" placeholder="e.g. Evening Gala, Special Occasions" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Country of Origin</label>
                        <input type="text" name="country_of_origin" value="{{ old('country_of_origin', 'Grasse, France') }}" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Top Notes</label>
                        <textarea name="top_notes" rows="2" placeholder="e.g. Bergamot, Italian Saffron, Cardamom" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">{{ old('top_notes') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Heart / Middle Notes</label>
                        <textarea name="heart_notes" rows="2" placeholder="e.g. Bulgarian Rose, Oud, Jasmine Sambac" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">{{ old('heart_notes') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Base Notes</label>
                        <textarea name="base_notes" rows="2" placeholder="e.g. Ambergris, Bourbon Vanilla, Smoked Leather" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">{{ old('base_notes') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Section 4: Photo Gallery Uploader -->
            <div class="bg-[#141414] border border-amber-500/20 rounded-xl p-6 shadow-2xl space-y-6">
                <h2 class="text-lg font-serif font-bold text-amber-400 border-b border-amber-500/10 pb-3">4. Product Media & Gallery Uploads</h2>
                
                <div class="border-2 border-dashed border-amber-500/30 hover:border-amber-400/60 rounded-xl p-8 text-center space-y-3 transition">
                    <svg class="w-10 h-10 text-amber-500/60 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <div class="text-sm text-amber-200/80 font-medium">Drag and drop high-resolution fragrance photos</div>
                    <p class="text-xs text-amber-200/40">Supports JPEG, PNG, WEBP up to 5MB (Max 10 images). Images are automatically optimized into Thumbnail, Medium, and Large sizes.</p>
                    <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="block mx-auto text-xs text-amber-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-500/20 file:text-amber-300 hover:file:bg-amber-500/30">
                </div>
            </div>

            <!-- Submit Controls -->
            <div class="flex items-center justify-end space-x-4 pt-4">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-amber-200/60 text-sm font-semibold rounded-lg transition">Cancel</a>
                <button type="submit" class="px-8 py-2.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-black font-bold text-sm rounded-lg shadow-lg shadow-amber-500/20 transition">Save Fragrance</button>
            </div>

        </form>
    </div>
</div>
@endsection
