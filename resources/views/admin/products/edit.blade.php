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
                <h1 class="text-3xl font-serif font-bold text-amber-400">Edit Fragrance: {{ $product->name }}</h1>
                <p class="text-xs text-amber-200/50 mt-1">Master SKU: <span class="font-mono text-amber-300">{{ $product->sku }}</span></p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.products.preview', $product) }}" target="_blank" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-amber-300 text-xs font-semibold rounded-lg transition">
                    Preview Page
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-amber-500/10 border border-amber-500/30 text-amber-300 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Photo Gallery Manager -->
        <div class="bg-[#141414] border border-amber-500/20 rounded-xl p-6 shadow-2xl space-y-6">
            <h2 class="text-lg font-serif font-bold text-amber-400 border-b border-amber-500/10 pb-3">Gallery Assets & Primary Image</h2>
            
            <!-- Existing Images Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-4">
                @forelse($product->images->sortBy('sort_order') as $img)
                    <div class="relative bg-zinc-900 border border-amber-500/20 rounded-xl p-2 group space-y-2">
                        <div class="w-full h-28 bg-black rounded-lg overflow-hidden relative">
                            <img src="{{ $img->medium_url }}" alt="Gallery Image" class="w-full h-full object-cover">
                            @if($img->is_primary)
                                <span class="absolute top-1 left-1 px-1.5 py-0.5 bg-amber-500 text-black font-bold text-[9px] uppercase rounded">Primary</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between pt-1 text-[11px]">
                            @if(! $img->is_primary)
                                <form method="POST" action="{{ route('admin.products.images.primary', [$product, $img]) }}">
                                    @csrf
                                    <button type="submit" class="text-amber-400 hover:underline">Set Primary</button>
                                </form>
                            @else
                                <span class="text-amber-200/50">Default</span>
                            @endif

                            <form method="POST" action="{{ route('admin.products.images.destroy', $img) }}" onclick="return confirm('Delete photo?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-6 text-center text-xs text-amber-200/40">No photos uploaded for this fragrance yet.</div>
                @endforelse
            </div>

            <!-- Upload More Images Form -->
            <form method="POST" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data" class="pt-4 border-t border-amber-500/10 flex items-center space-x-3">
                @csrf
                <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" required class="text-xs text-amber-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-500/20 file:text-amber-300">
                <button type="submit" class="px-4 py-2 bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 text-xs font-semibold rounded-lg border border-amber-500/30">
                    Upload & Optimize Photos
                </button>
            </form>
        </div>

        <!-- Main Edit Form -->
        <form method="POST" action="{{ route('admin.products.update', $product) }}" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Section 1: General Info -->
            <div class="bg-[#141414] border border-amber-500/20 rounded-xl p-6 shadow-2xl space-y-6">
                <h2 class="text-lg font-serif font-bold text-amber-400 border-b border-amber-500/10 pb-3">1. General Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Fragrance Name *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Master SKU *</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Category *</label>
                        <select name="category_id" required class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Brand *</label>
                        <select name="brand_id" required class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Publication Status *</label>
                        @php $currStatus = $product->status->value ?? $product->status; @endphp
                        <select name="status" required class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                            <option value="active" {{ old('status', $currStatus) === 'active' ? 'selected' : '' }}>Active (Published on Storefront)</option>
                            <option value="draft" {{ old('status', $currStatus) === 'draft' ? 'selected' : '' }}>Draft (Private Preview Only)</option>
                            <option value="hidden" {{ old('status', $currStatus) === 'hidden' ? 'selected' : '' }}>Hidden (Direct Link Only)</option>
                            <option value="archived" {{ old('status', $currStatus) === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Gender Focus</label>
                        <select name="gender" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                            <option value="unisex" {{ old('gender', $product->gender) === 'unisex' ? 'selected' : '' }}>Unisex</option>
                            <option value="male" {{ old('gender', $product->gender) === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $product->gender) === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Short Description</label>
                        <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Full Story & Description</label>
                        <textarea name="description" rows="4" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>

                <!-- Badges -->
                <div class="flex items-center space-x-6 pt-2 border-t border-amber-500/10">
                    <label class="inline-flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded border-amber-500/40 bg-zinc-900 text-amber-500">
                        <span class="text-xs text-amber-200/80 uppercase">Featured Fragrance</span>
                    </label>
                    <label class="inline-flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival', $product->is_new_arrival) ? 'checked' : '' }} class="rounded border-amber-500/40 bg-zinc-900 text-amber-500">
                        <span class="text-xs text-amber-200/80 uppercase">New Arrival</span>
                    </label>
                    <label class="inline-flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }} class="rounded border-amber-500/40 bg-zinc-900 text-amber-500">
                        <span class="text-xs text-amber-200/80 uppercase">Best Seller</span>
                    </label>
                </div>
            </div>

            <!-- Section 2: Pricing & Inventory -->
            <div class="bg-[#141414] border border-amber-500/20 rounded-xl p-6 shadow-2xl space-y-6">
                <h2 class="text-lg font-serif font-bold text-amber-400 border-b border-amber-500/10 pb-3">2. Pricing & Inventory</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Base Price ($) *</label>
                        <input type="number" step="0.01" name="base_price" value="{{ old('base_price', $product->base_price) }}" required class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Sale Price ($)</label>
                        <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Stock Quantity *</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Section 3: Olfactory Notes & Profile -->
            <div class="bg-[#141414] border border-amber-500/20 rounded-xl p-6 shadow-2xl space-y-6">
                <h2 class="text-lg font-serif font-bold text-amber-400 border-b border-amber-500/10 pb-3">3. Bespoke Olfactory Profile</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Fragrance Family</label>
                        <input type="text" name="fragrance_family" value="{{ old('fragrance_family', $product->fragrance_family) }}" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Concentration</label>
                        <input type="text" name="concentration" value="{{ old('concentration', $product->concentration) }}" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Longevity</label>
                        <input type="text" name="longevity" value="{{ old('longevity', $product->longevity) }}" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Projection</label>
                        <input type="text" name="projection" value="{{ old('projection', $product->projection) }}" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Occasion</label>
                        <input type="text" name="occasion" value="{{ old('occasion', $product->occasion) }}" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Country of Origin</label>
                        <input type="text" name="country_of_origin" value="{{ old('country_of_origin', $product->country_of_origin) }}" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Top Notes</label>
                        <textarea name="top_notes" rows="2" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">{{ old('top_notes', $product->top_notes) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Heart Notes</label>
                        <textarea name="heart_notes" rows="2" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">{{ old('heart_notes', $product->heart_notes) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-medium text-amber-200/60 mb-1">Base Notes</label>
                        <textarea name="base_notes" rows="2" class="w-full bg-[#1a1a1a] border border-amber-500/30 rounded-lg px-3 py-2 text-sm text-amber-100 focus:border-amber-400 focus:outline-none">{{ old('base_notes', $product->base_notes) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Submit Controls -->
            <div class="flex items-center justify-end space-x-4 pt-4">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-amber-200/60 text-sm font-semibold rounded-lg transition">Cancel</a>
                <button type="submit" class="px-8 py-2.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-black font-bold text-sm rounded-lg shadow-lg shadow-amber-500/20 transition">Update Fragrance</button>
            </div>

        </form>
    </div>
</div>
@endsection
