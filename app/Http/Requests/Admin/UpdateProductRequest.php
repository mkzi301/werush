<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $productId = $this->route('product') ? $this->route('product')->id : null;

        return [
            'name'              => ['required', 'string', 'max:255'],
            'slug'              => ['nullable', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($productId)],
            'sku'               => ['required', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($productId)],
            'category_id'       => ['required', 'exists:categories,id'],
            'brand_id'          => ['required', 'exists:brands,id'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description'       => ['nullable', 'string'],
            'base_price'        => ['required', 'numeric', 'min:0'],
            'sale_price'        => ['nullable', 'numeric', 'min:0', 'lt:base_price'],
            'stock'             => ['required', 'integer', 'min:0'],
            'tax_rate'          => ['required', 'numeric', 'min:0', 'max:100'],
            'status'            => ['required', new Enum(ProductStatus::class)],
            'gender'            => ['nullable', 'string', 'in:unisex,male,female'],
            'fragrance_family'  => ['nullable', 'string', 'max:100'],
            'concentration'     => ['nullable', 'string', 'max:50'],
            'longevity'         => ['nullable', 'string', 'max:100'],
            'projection'        => ['nullable', 'string', 'max:100'],
            'occasion'          => ['nullable', 'string', 'max:100'],
            'season'            => ['nullable', 'string', 'max:100'],
            'country_of_origin' => ['nullable', 'string', 'max:100'],
            'fragrance_notes'   => ['nullable', 'string'],
            'top_notes'         => ['nullable', 'string'],
            'heart_notes'       => ['nullable', 'string'],
            'base_notes'        => ['nullable', 'string'],
            'ingredients'       => ['nullable', 'string'],
            'how_to_use'        => ['nullable', 'string'],
            'is_featured'       => ['nullable', 'boolean'],
            'is_new_arrival'    => ['nullable', 'boolean'],
            'is_best_seller'    => ['nullable', 'boolean'],
            'is_active'         => ['nullable', 'boolean'],
            'meta_title'        => ['nullable', 'string', 'max:255'],
            'meta_description'  => ['nullable', 'string', 'max:500'],
            'og_image'          => ['nullable', 'string', 'max:255'],
            'canonical_url'     => ['nullable', 'url', 'max:255'],
            'variants'          => ['nullable', 'array'],
            'variants.*.id'     => ['nullable', 'integer', 'exists:product_variants,id'],
            'variants.*.name'   => ['required_with:variants', 'string', 'max:100'],
            'variants.*.sku'    => ['required_with:variants', 'string', 'max:100'],
            'variants.*.price'  => ['required_with:variants', 'numeric', 'min:0'],
            'variants.*.stock'  => ['required_with:variants', 'integer', 'min:0'],
            'images'            => ['nullable', 'array', 'max:10'],
            'images.*'          => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ];
    }
}
