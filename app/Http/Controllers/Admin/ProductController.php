<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Inventory\Services\InventoryService;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Services\ProductService;
use App\Enums\InventoryMovementType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly InventoryService $inventoryService,
    ) {}

    /**
     * Admin Product Listing Data Table with search, filters, sorting & pagination.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Product::class);

        $filters = [
            'search'       => $request->input('search'),
            'category_id'  => $request->input('category_id'),
            'brand_id'     => $request->input('brand_id'),
            'gender'       => $request->input('gender'),
            'status'       => $request->input('status'),
            'featured'     => $request->boolean('featured'),
            'best_seller'  => $request->boolean('best_seller'),
            'new_arrival'  => $request->boolean('new_arrival'),
            'stock_status' => $request->input('stock_status'),
            'trashed'      => $request->input('trashed'),
            'sort_by'      => $request->input('sort_by', 'newest'),
        ];

        $products = $this->productService->getAdminPaginatedProducts($filters);
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.products.index', compact('products', 'categories', 'brands', 'filters'));
    }

    /**
     * Show form to create a new luxury fragrance.
     */
    public function create(): View
    {
        Gate::authorize('create', Product::class);

        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.products.create', compact('categories', 'brands'));
    }

    /**
     * Store new product and its variants/images.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $images = $request->file('images', []);
        $product = $this->productService->createProduct($request->validated(), $images);

        return redirect()->route('admin.products.index')->with('success', "Fragrance '{$product->name}' created successfully.");
    }

    /**
     * Show form to edit product details and manage gallery images.
     */
    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        $product->load(['variants', 'images', 'category', 'brand']);
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    /**
     * Update product details, variants, and upload new images.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $newImages = $request->file('images', []);
        $updatedProduct = $this->productService->updateProduct($product, $request->validated(), $newImages);

        return redirect()->route('admin.products.index')->with('success', "Fragrance '{$updatedProduct->name}' updated successfully.");
    }

    /**
     * Soft delete a product.
     */
    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        $this->productService->deleteProduct($product);

        return redirect()->back()->with('success', "Fragrance '{$product->name}' soft-deleted successfully.");
    }

    /**
     * Restore soft-deleted product.
     */
    public function restore(Product $product): RedirectResponse
    {
        Gate::authorize('restore', $product);

        $this->productService->restoreProduct($product);

        return redirect()->back()->with('success', "Fragrance '{$product->name}' restored successfully.");
    }

    /**
     * Force delete product and purge physical image files.
     */
    public function forceDelete(Product $product): RedirectResponse
    {
        Gate::authorize('forceDelete', $product);

        $this->productService->forceDeleteProduct($product);

        return redirect()->back()->with('success', "Fragrance permanently deleted.");
    }

    /**
     * Bulk actions (activate, deactivate, draft, delete, restore).
     */
    public function bulkAction(Request $request): RedirectResponse
    {
        Gate::authorize('viewAny', Product::class);

        $request->validate([
            'ids'    => ['required', 'array'],
            'ids.*'  => ['integer'],
            'action' => ['required', 'in:activate,deactivate,draft,delete,restore'],
        ]);

        $ids = $request->input('ids', []);
        $action = $request->input('action');

        $statusMap = [
            'activate'   => \App\Enums\ProductStatus::Active->value,
            'deactivate' => \App\Enums\ProductStatus::Hidden->value,
            'draft'      => \App\Enums\ProductStatus::Draft->value,
        ];

        if (in_array($action, ['activate', 'deactivate', 'draft'], true)) {
            $this->productService->bulkAction($ids, 'status', $statusMap[$action]);
        } elseif ($action === 'delete') {
            $this->productService->bulkAction($ids, 'delete');
        } elseif ($action === 'restore') {
            $this->productService->bulkAction($ids, 'restore');
        }

        return redirect()->back()->with('success', "Bulk {$action} action completed.");
    }

    /**
     * Inline quick stock adjustment shortcut using Phase 2 InventoryService.
     */
    public function quickAdjustStock(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        Gate::authorize('update', $product);

        $request->validate([
            'new_stock' => ['required', 'integer', 'min:0'],
            'reason'    => ['required', 'string', 'max:255'],
        ]);

        $newStock = (int) $request->input('new_stock');
        $reason = $request->input('reason');

        // Adjust primary variant or main product
        $primaryVariant = $product->variants->first();
        if ($primaryVariant) {
            $this->inventoryService->manualStockAdjustment(
                $primaryVariant,
                $newStock,
                InventoryMovementType::AdminAdjustment,
                $reason,
                auth()->id()
            );
        } else {
            $product->update(['stock' => $newStock]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message'   => "Stock adjusted to {$newStock} for {$product->name}.",
                'new_stock' => $newStock,
            ]);
        }

        return redirect()->back()->with('success', "Stock updated for '{$product->name}'.");
    }

    public function preview(Product $product): View
    {
        Gate::authorize('preview', $product);

        $product->load(['variants', 'images', 'category', 'brand', 'approvedReviews.user']);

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

        $recentlyViewed = new \Illuminate\Database\Eloquent\Collection();

        return view('shop.show', compact(
            'product',
            'relatedProducts',
            'sameBrandProducts',
            'sameCategoryProducts',
            'recentlyViewed'
        ));
    }
}
