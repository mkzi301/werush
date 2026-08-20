<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Services\BrandService;
use App\Domains\Shop\Services\CategoryService;
use App\Domains\Shop\Services\ProductService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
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
        // Cache only product IDs — never Eloquent objects — to avoid __PHP_Incomplete_Class
        // on deserialization when config/cache.php 'serializable_classes' => false is set.

        $featuredIds = Cache::remember('homepage_featured_products', 3600, function () {
            return Product::active()
                ->featured()
                ->orderByDesc('created_at')
                ->limit(8)
                ->pluck('id')
                ->all();
        });
        $featuredProducts = $featuredIds
            ? Product::with(['brand', 'category', 'images', 'variants'])
                ->whereIn('id', $featuredIds)
                ->get()
                ->sortBy(fn ($p) => array_search($p->id, $featuredIds))
                ->values()
            : collect();

        $newArrivalIds = Cache::remember('homepage_new_arrivals', 3600, function () {
            return Product::active()
                ->where('is_new_arrival', true)
                ->orderByDesc('created_at')
                ->limit(8)
                ->pluck('id')
                ->all();
        });
        $newArrivals = $newArrivalIds
            ? Product::with(['brand', 'category', 'images', 'variants'])
                ->whereIn('id', $newArrivalIds)
                ->get()
                ->sortBy(fn ($p) => array_search($p->id, $newArrivalIds))
                ->values()
            : collect();

        $bestSellerIds = Cache::remember('homepage_best_sellers', 3600, function () {
            return Product::active()
                ->where('is_best_seller', true)
                ->orderByDesc('created_at')
                ->limit(8)
                ->pluck('id')
                ->all();
        });
        $bestSellers = $bestSellerIds
            ? Product::with(['brand', 'category', 'images', 'variants'])
                ->whereIn('id', $bestSellerIds)
                ->get()
                ->sortBy(fn ($p) => array_search($p->id, $bestSellerIds))
                ->values()
            : collect();

        $trendingIds = Cache::remember('homepage_trending_products', 3600, function () {
            return Product::active()
                ->orderByDesc('rating')
                ->limit(8)
                ->pluck('id')
                ->all();
        });
        $trendingProducts = $trendingIds
            ? Product::with(['brand', 'category', 'images', 'variants'])
                ->whereIn('id', $trendingIds)
                ->get()
                ->sortBy(fn ($p) => array_search($p->id, $trendingIds))
                ->values()
            : collect();

        $categoryIds = Cache::remember('navigation_categories', 3600, function () {
            return $this->categoryService->getNavigationTree()->pluck('id')->all();
        });
        $categories = $categoryIds
            ? \App\Domains\Shop\Models\Category::active()
                ->topLevel()
                ->ordered()
                ->with(['children' => fn ($q) => $q->active()->ordered()])
                ->whereIn('id', $categoryIds)
                ->get()
            : collect();

        $brandIds = Cache::remember('active_brands', 3600, function () {
            return $this->brandService->getAllActive()->pluck('id')->all();
        });
        $brands = $brandIds
            ? \App\Domains\Shop\Models\Brand::whereIn('id', $brandIds)
                ->orderBy('name')
                ->get()
            : collect();

        // Load recently viewed products from session (up to 6 for the home page)
        $recentlyViewed = $this->getRecentlyViewedProducts(6);

        return view('shop.home', compact(
            'featuredProducts',
            'newArrivals',
            'bestSellers',
            'trendingProducts',
            'categories',
            'brands',
            'recentlyViewed'
        ));
    }


    /**
     * Retrieve recently viewed products list from session.
     */
    private function getRecentlyViewedProducts(int $limit): \Illuminate\Database\Eloquent\Collection
    {
        $ids = session()->get('recently_viewed', []);
        if (empty($ids)) {
            return new \Illuminate\Database\Eloquent\Collection();
        }

        $products = Product::whereIn('id', $ids)
            ->where('is_active', true)
            ->with(['brand', 'category', 'images'])
            ->get();

        // Sort items back to match session list (most recent first)
        return $products->sortBy(function ($product) use ($ids) {
            return array_search($product->id, $ids);
        })->take($limit)->values();
    }
}
