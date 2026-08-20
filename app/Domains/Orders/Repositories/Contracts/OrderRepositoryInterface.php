<?php

declare(strict_types=1);

namespace App\Domains\Orders\Repositories\Contracts;

use App\Domains\Orders\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function createOrder(array $data, array $items): Order;

    public function getOrdersForUser(int $userId): Collection;

    public function findWithItems(int $orderId): ?Order;

    public function getAllWithDetails(): Collection;

    public function getPaginatedOrdersForAdmin(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function getOrderStatistics(): array;

    public function bulkUpdateStatus(array $ids, string $status): int;
}
