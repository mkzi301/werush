<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Orders\Models\Order;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Product;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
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
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
