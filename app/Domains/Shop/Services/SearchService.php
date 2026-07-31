<?php

declare(strict_types=1);

namespace App\Domains\Shop\Services;

use App\Domains\Shop\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SearchService
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
    ) {}

    /**
     * Search products by keyword (fuzzy matching product name, brand, category, notes, ingredients).
     */
    public function search(string $keyword, int $perPage = 12, array $additionalFilters = []): LengthAwarePaginator
    {
        $filters = array_merge($additionalFilters, [
            'search' => $keyword,
        ]);

        return $this->productRepository->paginate($perPage, $filters);
    }
}
