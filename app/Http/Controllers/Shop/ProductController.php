<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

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

        // Fetch related or popular fragrances to showcase
        $relatedProducts = $this->productService->getFeaturedProducts(4);

        return view('shop.show', compact('product', 'relatedProducts'));
    }
}
