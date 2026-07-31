<?php

declare(strict_types=1);

namespace App\Domains\Shop\Repositories\Contracts;

use App\Domains\Shop\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryInterface
{
    public function findById(int $id): ?Product;

    public function findBySlug(string $slug): ?Product;

    public function findFeatured(int $limit = 8): Collection;

    public function paginate(int $perPage = 12, array $filters = []): LengthAwarePaginator;

    public function getAdminPaginatedList(array $filters = [], int $perPage = 20): LengthAwarePaginator;

    public function bulkUpdateStatus(array $ids, string $status): int;

    public function bulkDelete(array $ids): int;

    public function bulkRestore(array $ids): int;

    public function countAll(): int;

    public function countActive(): int;

    public function countLowStock(): int;
}
