<?php

declare(strict_types=1);

namespace App\Domains\Shop\Repositories;

use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository implements ProductRepositoryInterface
{
    public function findById(int $id): ?Product
    {
        return Product::with(['category', 'brand', 'images', 'variants'])->find($id);
    }

    public function findBySlug(string $slug): ?Product
    {
        return Product::with(['category', 'brand', 'images', 'variants'])
            ->where('slug', $slug)
            ->first();
    }

    public function findFeatured(int $limit = 8): Collection
    {
        return Product::active()
            ->featured()
            ->with(['brand', 'images'])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    public function paginate(int $perPage = 12, array $filters = []): LengthAwarePaginator
    {
        $query = Product::active()
            ->with(['category', 'brand', 'images'])
            ->orderByDesc('is_featured')
            ->orderByDesc('created_at');

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }

        if (! empty($filters['in_stock'])) {
            $query->inStock();
        }

        return $query->paginate($perPage);
    }

    public function countAll(): int
    {
        return Product::count();
    }

    public function countActive(): int
    {
        return Product::active()->count();
    }

    public function countLowStock(): int
    {
        return Product::lowStock()->count();
    }
}
