<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Orders\Models\Order;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Product;
use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin analytics dashboard with charts.
     */
    public function index(): View
    {
        $stats = [
            'total_products'   => Product::count(),
            'active_products'  => Product::active()->count(),
            'total_categories' => Category::count(),
            'total_brands'     => Brand::count(),
            'total_orders'     => Order::count(),
            'total_customers'  => User::customers()->count(),
            'low_stock'        => Product::lowStock()->count(),
            'total_revenue'    => (float) Order::whereNotIn('status', [
                \App\Enums\OrderStatus::Cancelled,
                \App\Enums\OrderStatus::Refunded,
            ])->sum('total'),
        ];

        // 1. Fetch recent orders
        $recentOrders = Order::with('user')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // 2. Fetch low stock products
        $lowStockProducts = Product::lowStock()
            ->with(['brand', 'category'])
            ->limit(5)
            ->get();

        // 3. Fetch top selling products (N+1 safe)
        $topSelling = DB::table('order_items')
            ->select('product_id', 'product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // 4. Fetch revenue and orders statistics for last 6 months (Database Agnostic)
        $ordersLast6Months = Order::where('created_at', '>=', Carbon::now()->subMonths(5)->startOfMonth())->get();

        $chartLabels = [];
        $chartRevenue = [];
        $chartOrders = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthObj = Carbon::now()->subMonths($i);
            $monthLabel = $monthObj->format('M Y');
            $yearMonth = $monthObj->format('Y-m');

            // Aggregate metrics inside PHP collection to avoid strftime vs DATE_FORMAT dialect conflicts
            $matches = $ordersLast6Months->filter(fn($order) => $order->created_at->format('Y-m') === $yearMonth);

            $chartLabels[] = $monthLabel;
            $chartOrders[] = $matches->count();
            $chartRevenue[] = (float) $matches->whereNotIn('status', [
                \App\Enums\OrderStatus::Cancelled,
                \App\Enums\OrderStatus::Refunded,
            ])->sum('total');
        }

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'lowStockProducts',
            'topSelling',
            'chartLabels',
            'chartRevenue',
            'chartOrders'
        ));
    }
}
