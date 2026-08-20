<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Services\ProductService;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    /**
     * Display product details page.
     */
    public function show(string $slug): View
    {
        $product = $this->productService->getProductBySlug($slug);

        if (! $product || ! $product->is_active) {
            abort(404, 'Requested fragrance is unavailable or does not exist.');
        }

        // 1. Log viewed product in session recently viewed list
        $recentlyViewedIds = session()->get('recently_viewed', []);
        
        // Remove if duplicate exists
        if (($key = array_search($product->id, $recentlyViewedIds)) !== false) {
            unset($recentlyViewedIds[$key]);
        }
        
        // Prepend (newest first)
        array_unshift($recentlyViewedIds, $product->id);
        
        // Slice to max 12
        $recentlyViewedIds = array_slice($recentlyViewedIds, 0, 12);
        session()->put('recently_viewed', $recentlyViewedIds);

        // 2. Fetch recommendations N+1 safe
        $relatedProducts = $this->productService->getRelatedProducts($product, 4);

        $sameBrandProducts = Product::active()
            ->where('brand_id', $product->brand_id)
            ->where('id', '!=', $product->id)
            ->with(['brand', 'category', 'images'])
            ->limit(4)
            ->get();

        $sameCategoryProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['brand', 'category', 'images'])
            ->limit(4)
            ->get();

        // 3. Load recently viewed products from session (up to 4 for this page)
        $recentlyViewed = $this->getRecentlyViewedProductsExceptCurrent($product->id, 4);

        return view('shop.show', compact(
            'product',
            'relatedProducts',
            'sameBrandProducts',
            'sameCategoryProducts',
            'recentlyViewed'
        ));
    }

    /**
     * Retrieve recently viewed items from session except active product.
     */
    private function getRecentlyViewedProductsExceptCurrent(int $currentId, int $limit): \Illuminate\Database\Eloquent\Collection
    {
        $ids = session()->get('recently_viewed', []);
        
        // Exclude current product
        $ids = array_filter($ids, fn($id) => $id !== $currentId);

        if (empty($ids)) {
            return new \Illuminate\Database\Eloquent\Collection();
        }

        $products = Product::whereIn('id', $ids)
            ->where('is_active', true)
            ->with(['brand', 'category', 'images'])
            ->get();

        return $products->sortBy(function ($product) use ($ids) {
            return array_search($product->id, $ids);
        })->take($limit)->values();
    }
}
