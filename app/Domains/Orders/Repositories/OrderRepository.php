<?php

declare(strict_types=1);

namespace App\Domains\Orders\Repositories;

use App\Domains\Orders\Models\Order;
use App\Domains\Orders\Models\OrderItem;
use App\Domains\Orders\Repositories\Contracts\OrderRepositoryInterface;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;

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
                    'tax_rate'     => $item['tax_rate'],
                    'tax_amount'   => $item['tax_amount'],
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

    public function getPaginatedOrdersForAdmin(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Order::with(['user', 'items']);

        // Search text
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('invoice_number', 'like', "%{$search}%")
                  ->orWhere('tracking_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  })
                  ->orWhere('address_snapshot->recipient_name', 'like', "%{$search}%")
                  ->orWhere('address_snapshot->phone', 'like', "%{$search}%");
            });
        }

        // Status filter
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Payment status filter
        if (! empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        // Date filters
        if (! empty($filters['date_from'])) {
            $query->where('created_at', '>=', Carbon::parse($filters['date_from'])->startOfDay());
        }
        if (! empty($filters['date_to'])) {
            $query->where('created_at', '<=', Carbon::parse($filters['date_to'])->endOfDay());
        }

        // Sorting
        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        
        $validSorts = ['created_at', 'total', 'order_number'];
        if (in_array($sort, $validSorts, true)) {
            $query->orderBy($sort, $direction === 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }

    public function getOrderStatistics(): array
    {
        $today = Carbon::now()->startOfDay();

        $stats = Order::selectRaw("
            COUNT(CASE WHEN created_at >= ? THEN 1 END) as today_count,
            COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_count,
            COUNT(CASE WHEN status = 'processing' THEN 1 END) as processing_count,
            COUNT(CASE WHEN status = 'packed' THEN 1 END) as packed_count,
            COUNT(CASE WHEN status = 'shipped' THEN 1 END) as shipped_count,
            COUNT(CASE WHEN status = 'delivered' THEN 1 END) as delivered_count,
            COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled_count,
            SUM(CASE WHEN status != 'cancelled' THEN total ELSE 0 END) as total_revenue,
            AVG(CASE WHEN status != 'cancelled' THEN total END) as average_order_value
        ", [$today])->first();

        return [
            'today_count'         => (int) ($stats->today_count ?? 0),
            'pending_count'       => (int) ($stats->pending_count ?? 0),
            'processing_count'    => (int) ($stats->processing_count ?? 0),
            'packed_count'        => (int) ($stats->packed_count ?? 0),
            'shipped_count'       => (int) ($stats->shipped_count ?? 0),
            'delivered_count'     => (int) ($stats->delivered_count ?? 0),
            'cancelled_count'     => (int) ($stats->cancelled_count ?? 0),
            'total_revenue'       => (float) ($stats->total_revenue ?? 0.00),
            'average_order_value' => (float) ($stats->average_order_value ?? 0.00),
        ];
    }

    public function bulkUpdateStatus(array $ids, string $status): int
    {
        return Order::whereIn('id', $ids)->update(['status' => $status]);
    }
}
