<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Services\BrandService;
use App\Domains\Shop\Services\CategoryService;
use App\Domains\Shop\Services\ProductService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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
            'category',          // string or array of slugs
            'brand',             // string or array of slugs
            'min_price',
            'max_price',
            'gender',
            'longevity',         // string or array of values
            'concentration',     // string or array of values
            'projection',        // string or array of values
            'season',            // string or array of values
            'occasion',          // string or array of values
            'fragrance_family',  // string or array of values
            'availability',      // 'in_stock' or 'out_of_stock'
            'sort_by',
            'search',
        ]);

        $products = $this->productService->getPaginatedProducts($filters);
        $products->withQueryString(); // Preserve parameters during pagination

        $categories = $this->categoryService->getAllActive();
        $brands = $this->brandService->getAllActive();

        // Save keyword in search history session array
        if (! empty($filters['search'])) {
            $recent = session()->get('recent_searches', []);
            if (($key = array_search($filters['search'], $recent)) !== false) {
                unset($recent[$key]);
            }
            array_unshift($recent, $filters['search']);
            session()->put('recent_searches', array_slice($recent, 0, 5));
        }

        return view('shop.index', compact('products', 'categories', 'brands', 'filters'));
    }

    /**
     * AJAX autocomplete search handler.
     */
    public function autocomplete(Request $request): JsonResponse
    {
        $query = $request->input('query', '');

        $products = [];
        if (strlen($query) >= 2) {
            $products = Product::active()
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('sku', 'like', "%{$query}%")
                      ->orWhere('fragrance_notes', 'like', "%{$query}%")
                      ->orWhereHas('brand', function ($qb) use ($query) {
                          $qb->where('name', 'like', "%{$query}%");
                      })
                      ->orWhereHas('category', function ($qc) use ($query) {
                          $qc->where('name', 'like', "%{$query}%");
                      });
                })
                ->with(['brand', 'images'])
                ->limit(5)
                ->get()
                ->map(function ($product) {
                    return [
                        'name'  => $product->name,
                        'slug'  => $product->slug,
                        'brand' => $product->brand->name ?? 'House Exclusive',
                        'image' => $product->primary_image?->thumbnail_url ?? asset('placeholder.png'),
                        'price' => number_format((float) $product->effective_price, 2),
                    ];
                });
        }

        return response()->json([
            'products' => $products,
            'recent'   => session()->get('recent_searches', []),
            'popular'  => ['Oud', 'Vanilla', 'Summer', 'Extraits', 'Bestseller'],
        ]);
    }

    /**
     * Render the dynamically compiled sitemap XML view.
     */
    public function sitemap(): Response
    {
        $content = view('shop.sitemap', [
            'products'   => Product::active()->get(),
            'categories' => $this->categoryService->getAllActive(),
            'brands'     => $this->brandService->getAllActive(),
        ])->render();

        return response($content, 200, [
            'Content-Type' => 'application/xml',
        ]);
    }

    /**
     * Output robots bot constraints configurations.
     */
    public function robots(): Response
    {
        $url = url('/');
        $txt = <<<TXT
User-agent: *
Allow: /
Disallow: /admin/
Disallow: /cart/
Disallow: /checkout/
Disallow: /wishlist/
Sitemap: {$url}/sitemap.xml
TXT;

        return response($txt, 200, [
            'Content-Type' => 'text/plain',
        ]);
    }
}
