@php
    $selectedCategories = is_array($filters['category'] ?? []) ? ($filters['category'] ?? []) : explode(',', $filters['category'] ?? '');
    $selectedBrands = is_array($filters['brand'] ?? []) ? ($filters['brand'] ?? []) : explode(',', $filters['brand'] ?? '');
    $selectedGenders = is_array($filters['gender'] ?? []) ? ($filters['gender'] ?? []) : explode(',', $filters['gender'] ?? '');
    $selectedLongevities = is_array($filters['longevity'] ?? []) ? ($filters['longevity'] ?? []) : explode(',', $filters['longevity'] ?? '');
    $selectedConcentrations = is_array($filters['concentration'] ?? []) ? ($filters['concentration'] ?? []) : explode(',', $filters['concentration'] ?? '');
    $selectedProjections = is_array($filters['projection'] ?? []) ? ($filters['projection'] ?? []) : explode(',', $filters['projection'] ?? '');
    $selectedSeasons = is_array($filters['season'] ?? []) ? ($filters['season'] ?? []) : explode(',', $filters['season'] ?? '');
    $selectedOccasions = is_array($filters['occasion'] ?? []) ? ($filters['occasion'] ?? []) : explode(',', $filters['occasion'] ?? '');
    $selectedFamilies = is_array($filters['fragrance_family'] ?? []) ? ($filters['fragrance_family'] ?? []) : explode(',', $filters['fragrance_family'] ?? '');
@endphp

<div class="space-y-6">

    {{-- Categories (Multi-select) --}}
    <div>
        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
            Categories
        </h4>
        <div class="space-y-2 max-h-40 overflow-y-auto pr-2">
            @foreach($categories as $category)
                <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                    <input type="checkbox" name="category[]" value="{{ $category->slug }}"
                           class="checkbox-luxury mr-2.5"
                           {{ in_array($category->slug, $selectedCategories) ? 'checked' : '' }}>
                    {{ $category->name }}
                </label>
            @endforeach
        </div>
    </div>

    {{-- Brands (Multi-select) --}}
    <div>
        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
            Brands
        </h4>
        <div class="space-y-2 max-h-40 overflow-y-auto pr-2">
            @foreach($brands as $brand)
                <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                    <input type="checkbox" name="brand[]" value="{{ $brand->slug }}"
                           class="checkbox-luxury mr-2.5"
                           {{ in_array($brand->slug, $selectedBrands) ? 'checked' : '' }}>
                    {{ $brand->name }}
                </label>
            @endforeach
        </div>
    </div>

    {{-- Genders (Multi-select) --}}
    <div>
        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
            Gender
        </h4>
        <div class="space-y-2">
            @foreach(['men' => 'Men', 'women' => 'Women', 'unisex' => 'Unisex'] as $val => $lbl)
                <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                    <input type="checkbox" name="gender[]" value="{{ $val }}"
                           class="checkbox-luxury mr-2.5"
                           {{ in_array($val, $selectedGenders) ? 'checked' : '' }}>
                    {{ $lbl }}
                </label>
            @endforeach
        </div>
    </div>

    {{-- Concentration (Multi-select) --}}
    <div>
        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
            Concentration
        </h4>
        <div class="space-y-2">
            @foreach(['Extrait de Parfum' => 'Extrait de Parfum', 'Eau de Parfum' => 'Eau de Parfum', 'Eau de Toilette' => 'Eau de Toilette', 'Eau de Cologne' => 'Eau de Cologne'] as $val => $lbl)
                <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                    <input type="checkbox" name="concentration[]" value="{{ $val }}"
                           class="checkbox-luxury mr-2.5"
                           {{ in_array($val, $selectedConcentrations) ? 'checked' : '' }}>
                    {{ $lbl }}
                </label>
            @endforeach
        </div>
    </div>

    {{-- Fragrance Family (Multi-select) --}}
    <div>
        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
            Fragrance Family
        </h4>
        <div class="space-y-2">
            @foreach(['Amber' => 'Amber', 'Woody' => 'Woody', 'Citrus' => 'Citrus', 'Floral' => 'Floral', 'Fresh' => 'Fresh', 'Warm Spicy' => 'Warm Spicy'] as $val => $lbl)
                <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                    <input type="checkbox" name="fragrance_family[]" value="{{ $val }}"
                           class="checkbox-luxury mr-2.5"
                           {{ in_array($val, $selectedFamilies) ? 'checked' : '' }}>
                    {{ $lbl }}
                </label>
            @endforeach
        </div>
    </div>

    {{-- Longevity (Multi-select) --}}
    <div>
        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
            Longevity
        </h4>
        <div class="space-y-2">
            @foreach(['4 hours' => '4 Hours', '8 hours' => '8 Hours', '12+ hours' => '12+ Hours'] as $val => $lbl)
                <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                    <input type="checkbox" name="longevity[]" value="{{ $val }}"
                           class="checkbox-luxury mr-2.5"
                           {{ in_array($val, $selectedLongevities) ? 'checked' : '' }}>
                    {{ $lbl }}
                </label>
            @endforeach
        </div>
    </div>

    {{-- Availability --}}
    <div>
        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
            Availability
        </h4>
        <div class="space-y-2">
            @foreach(['all' => 'All Products', 'in_stock' => 'In Stock Only', 'out_of_stock' => 'Out of Stock Only'] as $val => $lbl)
                <label class="flex items-center cursor-pointer text-xs text-[var(--color-obsidian-300)] hover:text-[var(--color-gold-400)] transition-colors">
                    <input type="radio" name="availability" value="{{ $val }}"
                           class="w-3.5 h-3.5 bg-transparent border-[rgba(212,160,23,0.3)] text-[var(--color-gold-500)] focus:ring-0 mr-2.5"
                           {{ ($filters['availability'] ?? 'all') === $val ? 'checked' : '' }}>
                    {{ $lbl }}
                </label>
            @endforeach
        </div>
    </div>

    {{-- Price Range Inputs --}}
    <div>
        <h4 class="text-[0.7rem] tracking-[0.2em] uppercase font-bold text-[var(--color-gold-400)] mb-3 pb-2 border-b border-[rgba(212,160,23,0.1)]">
            Price Range (₹)
        </h4>
        <div class="grid grid-cols-2 gap-2 mb-3">
            <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" placeholder="Min"
                   class="bg-[var(--color-obsidian-900)] text-[var(--color-obsidian-200)] border border-[rgba(212,160,23,0.2)] text-xs p-2 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)]"
                   aria-label="Minimum price">
            <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" placeholder="Max"
                   class="bg-[var(--color-obsidian-900)] text-[var(--color-obsidian-200)] border border-[rgba(212,160,23,0.2)] text-xs p-2 rounded-[2px] focus:outline-none focus:border-[var(--color-gold-400)]"
                   aria-label="Maximum price">
        </div>
    </div>

    {{-- Actions --}}
    <div class="pt-4 border-t border-[rgba(212,160,23,0.1)] space-y-2">
        <button type="submit" class="btn-gold !py-2 w-full text-[0.65rem] font-semibold uppercase tracking-wider">
            Apply Filters
        </button>
        <a href="{{ route('shop.products.index') }}" class="btn-ghost !py-2 w-full text-[0.65rem] text-center block font-semibold uppercase tracking-wider">
            Reset Filters
        </a>
    </div>

</div>
