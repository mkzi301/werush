@extends('layouts.admin')

@section('title', 'Adjust Inventory')
@section('heading', 'Adjust Inventory')

@section('content')
<div class="min-h-screen bg-[var(--color-obsidian-900)] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto space-y-8">
        
        <div class="flex items-center justify-between border-b border-[rgba(212,160,23,0.15)] pb-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-light text-[var(--color-gold-400)] uppercase tracking-wider">
                    Adjust Inventory Stock
                </h1>
                <p class="text-xs text-zinc-400 mt-1">Manual stock correction, restock, or damaged inventory logging.</p>
            </div>
            <a href="{{ route('admin.inventory.index') }}" class="text-xs text-zinc-400 hover:text-[var(--color-gold-400)] uppercase tracking-wider underline">
                &larr; Back to Dashboard
            </a>
        </div>

        <div class="card-luxury p-8">
            <form method="POST" action="{{ route('admin.inventory.store_adjustment') }}" class="space-y-6">
                @csrf

                <!-- Variant Selector -->
                <div>
                    <label for="product_variant_id" class="block text-xs uppercase tracking-wider text-zinc-400 mb-2">
                        Select Fragrance Variant <span class="text-red-400">*</span>
                    </label>
                    <select id="product_variant_id" name="product_variant_id" required class="w-full bg-zinc-900 border border-zinc-700 text-zinc-200 text-xs rounded p-3 focus:border-[var(--color-gold-500)] focus:ring-1 focus:ring-[var(--color-gold-500)]">
                        <option value="">-- Choose Fragrance Variant --</option>
                        @foreach ($variants as $v)
                            <option value="{{ $v->id }}" {{ request('variant_id') == $v->id ? 'selected' : '' }}>
                                {{ $v->product->name }} ({{ $v->name }}) — Current Total Stock: {{ $v->stock_quantity }} (Available: {{ $v->available_stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('product_variant_id')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- New Stock Quantity -->
                <div>
                    <label for="new_stock_quantity" class="block text-xs uppercase tracking-wider text-zinc-400 mb-2">
                        New Total Stock Quantity <span class="text-red-400">*</span>
                    </label>
                    <input type="number" id="new_stock_quantity" name="new_stock_quantity" min="0" required value="{{ old('new_stock_quantity', 0) }}" class="w-full bg-zinc-900 border border-zinc-700 text-zinc-200 text-xs rounded p-3 focus:border-[var(--color-gold-500)] focus:ring-1 focus:ring-[var(--color-gold-500)]">
                    @error('new_stock_quantity')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Movement Type -->
                <div>
                    <label for="movement_type" class="block text-xs uppercase tracking-wider text-zinc-400 mb-2">
                        Adjustment Type <span class="text-red-400">*</span>
                    </label>
                    <select id="movement_type" name="movement_type" required class="w-full bg-zinc-900 border border-zinc-700 text-zinc-200 text-xs rounded p-3 focus:border-[var(--color-gold-500)] focus:ring-1 focus:ring-[var(--color-gold-500)]">
                        @foreach ($movementTypes as $key => $label)
                            <option value="{{ $key }}" {{ old('movement_type') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('movement_type')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Audit Reason -->
                <div>
                    <label for="reason" class="block text-xs uppercase tracking-wider text-zinc-400 mb-2">
                        Audit Reason & Details <span class="text-red-400">*</span>
                    </label>
                    <textarea id="reason" name="reason" rows="3" required placeholder="Explain why this stock adjustment is being made..." class="w-full bg-zinc-900 border border-zinc-700 text-zinc-200 text-xs rounded p-3 focus:border-[var(--color-gold-500)] focus:ring-1 focus:ring-[var(--color-gold-500)]">{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="pt-4 border-t border-zinc-800 flex justify-end space-x-3">
                    <a href="{{ route('admin.inventory.index') }}" class="px-5 py-2.5 border border-zinc-700 text-zinc-400 hover:text-zinc-200 text-xs uppercase tracking-wider rounded">
                        Cancel
                    </a>
                    <button type="submit" class="btn-gold-sm text-xs uppercase tracking-wider px-6 py-2.5">
                        Save Stock Adjustment
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
