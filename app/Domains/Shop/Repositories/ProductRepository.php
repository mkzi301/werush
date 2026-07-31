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
            ->with(['category', 'brand', 'images']);

        // 1. Search Query
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('fragrance_notes', 'like', "%{$search}%")
                  ->orWhere('ingredients', 'like', "%{$search}%")
                  ->orWhereHas('brand', function ($qb) use ($search) {
                      $qb->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('category', function ($qc) use ($search) {
                      $qc->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // 2. Category Filter (slug or ID)
        if (! empty($filters['category'])) {
            $query->whereHas('category', function ($q) use ($filters) {
                $q->where('slug', $filters['category']);
            });
        } elseif (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // 3. Brand Filter (slug or ID)
        if (! empty($filters['brand'])) {
            $query->whereHas('brand', function ($q) use ($filters) {
                $q->where('slug', $filters['brand']);
            });
        } elseif (! empty($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }

        // 4. Gender Filter
        if (! empty($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }

        // 5. Longevity Filter
        if (! empty($filters['longevity'])) {
            $query->where('longevity', $filters['longevity']);
        }

        // 6. Price Range Filters
        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $query->where(function ($q) use ($filters) {
                $q->whereRaw('COALESCE(sale_price, base_price) >= ?', [$filters['min_price']]);
            });
        }
        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $query->where(function ($q) use ($filters) {
                $q->whereRaw('COALESCE(sale_price, base_price) <= ?', [$filters['max_price']]);
            });
        }

        // 7. Stock status
        if (! empty($filters['in_stock'])) {
            $query->inStock();
        }

        // 8. Sorting
        $sortBy = $filters['sort_by'] ?? 'newest';
        switch ($sortBy) {
            case 'price_asc':
                $query->orderByRaw('COALESCE(sale_price, base_price) ASC');
                break;
            case 'price_desc':
                $query->orderByRaw('COALESCE(sale_price, base_price) DESC');
                break;
            case 'best_selling':
                $query->orderByDesc('is_featured')->orderByDesc('rating');
                break;
            case 'newest':
            default:
                $query->orderByDesc('created_at');
                break;
        }

        return $query->paginate($perPage);
    }

    public function getAdminPaginatedList(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Product::withTrashed()
            ->with(['category', 'brand', 'images', 'variants']);

        if (! empty($filters['trashed']) && $filters['trashed'] === 'only') {
            $query->onlyTrashed();
        }

        if (! empty($filters['search'])) {
            $term = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                  ->orWhere('sku', 'like', $term)
                  ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', $term))
                  ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $term));
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }

        if (! empty($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }

        if (! empty($filters['featured'])) {
            $query->where('is_featured', true);
        }

        if (! empty($filters['best_seller'])) {
            $query->where('is_best_seller', true);
        }

        if (! empty($filters['new_arrival'])) {
            $query->where('is_new_arrival', true);
        }

        if (! empty($filters['stock_status'])) {
            if ($filters['stock_status'] === 'low') {
                $query->where('stock', '>', 0)->where('stock', '<=', 5);
            } elseif ($filters['stock_status'] === 'out') {
                $query->where('stock', '<=', 0);
            }
        }

        $sortBy = $filters['sort_by'] ?? 'newest';
        match ($sortBy) {
            'name_asc'   => $query->orderBy('name'),
            'name_desc'  => $query->orderByDesc('name'),
            'price_asc'  => $query->orderBy('base_price'),
            'price_desc' => $query->orderByDesc('base_price'),
            'stock_asc'  => $query->orderBy('stock'),
            'stock_desc' => $query->orderByDesc('stock'),
            default      => $query->orderByDesc('created_at'),
        };

        return $query->paginate($perPage);
    }

    public function bulkUpdateStatus(array $ids, string $status): int
    {
        return Product::whereIn('id', $ids)->update(['status' => $status]);
    }

    public function bulkDelete(array $ids): int
    {
        return Product::whereIn('id', $ids)->delete();
    }

    public function bulkRestore(array $ids): int
    {
        return Product::withTrashed()->whereIn('id', $ids)->restore();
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
