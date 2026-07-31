<?php

declare(strict_types=1);

namespace App\Domains\Orders\Repositories\Contracts;

use App\Domains\Orders\Models\Order;
use Illuminate\Database\Eloquent\Collection;

interface OrderRepositoryInterface
{
    public function createOrder(array $data, array $items): Order;

    public function getOrdersForUser(int $userId): Collection;

    public function findWithItems(int $orderId): ?Order;

    public function getAllWithDetails(): Collection;
}
