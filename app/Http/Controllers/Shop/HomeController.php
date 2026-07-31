<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Domains\Shop\Services\BrandService;
use App\Domains\Shop\Services\CategoryService;
use App\Domains\Shop\Services\ProductService;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly CategoryService $categoryService,
        private readonly BrandService $brandService,
    ) {}

    /**
     * Display the luxury storefront homepage.
     */
    public function index(): View
    {
        // Fetch 8 featured products
        $featuredProducts = $this->productService->getFeaturedProducts(8);

        // Fetch top-level categories
        $categories = $this->categoryService->getNavigationTree();

        // Fetch active brands
        $brands = $this->brandService->getAllActive();

        return view('shop.home', compact('featuredProducts', 'categories', 'brands'));
    }
}
