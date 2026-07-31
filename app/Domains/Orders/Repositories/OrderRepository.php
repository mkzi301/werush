<?php

declare(strict_types=1);

namespace App\Domains\Orders\Repositories;

use App\Domains\Orders\Models\Order;
use App\Domains\Orders\Models\OrderItem;
use App\Domains\Orders\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class OrderRepository implements OrderRepositoryInterface
{
    public function createOrder(array $data, array $items): Order
    {
        return DB::transaction(function () use ($data, $items) {
            // Create main order record
            $order = Order::create($data);

            // Create each item record
            foreach ($items as $item) {
                $order->items()->create([
                    'product_id'   => $item['product_id'],
                    'variant_id'   => $item['variant_id'],
                    'product_name' => $item['product_name'],
                    'variant_name' => $item['variant_name'],
                    'sku'          => $item['sku'],
                    'unit_price'   => $item['unit_price'],
                    'quantity'     => $item['quantity'],
                    'subtotal'     => $item['subtotal'],
                ]);
            }

            return $order;
        });
    }

    public function getOrdersForUser(int $userId): Collection
    {
        return Order::where('user_id', $userId)
            ->with(['items.product.brand', 'items.product.images'])
            ->orderByDesc('created_at')
            ->get();
    }

    public function findWithItems(int $orderId): ?Order
    {
        return Order::with(['items.product.brand', 'items.product.images', 'user', 'address'])
            ->find($orderId);
    }

    public function getAllWithDetails(): Collection
    {
        return Order::with(['user', 'items'])
            ->orderByDesc('created_at')
            ->get();
    }
}
