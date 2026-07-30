<?php

declare(strict_types=1);

namespace App\Domains\Shop\Services;

use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
    ) {}

    public function getFeaturedProducts(int $limit = 8): Collection
    {
        return $this->products->findFeatured($limit);
    }

    public function getPaginatedProducts(array $filters = []): LengthAwarePaginator
    {
        $perPage = config('werush.shop.products_per_page', 12);

        return $this->products->paginate($perPage, $filters);
    }

    public function getProductBySlug(string $slug): ?Product
    {
        return $this->products->findBySlug($slug);
    }

    public function getProductById(int $id): ?Product
    {
        return $this->products->findById($id);
    }

    public function getDashboardStats(): array
    {
        return [
            'total'     => $this->products->countAll(),
            'active'    => $this->products->countActive(),
            'low_stock' => $this->products->countLowStock(),
        ];
    }
}
