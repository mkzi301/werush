<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Domains\Shop\Services\BrandService;
use App\Domains\Shop\Services\CategoryService;
use App\Domains\Shop\Services\ProductService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly CategoryService $categoryService,
        private readonly BrandService $brandService,
    ) {}

    /**
     * Display shop listings with advanced search & filters.
     */
    public function index(Request $request): View
    {
        $filters = $request->only([
            'category',
            'brand',
            'min_price',
            'max_price',
            'gender',
            'longevity',
            'sort_by',
            'search',
        ]);

        $products = $this->productService->getPaginatedProducts($filters);
        $categories = $this->categoryService->getAllActive();
        $brands = $this->brandService->getAllActive();

        return view('shop.index', compact('products', 'categories', 'brands', 'filters'));
    }
}
