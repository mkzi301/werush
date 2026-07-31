<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductImage;
use App\Domains\Shop\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderImagesRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProductImageController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    /**
     * Upload photos for a product.
     */
    public function store(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $product);

        $request->validate([
            'images'   => ['required', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        $this->productService->uploadProductImages($product, $request->file('images', []));

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Product images uploaded and optimized successfully.']);
        }

        return redirect()->back()->with('success', 'Product images uploaded successfully.');
    }

    /**
     * Set primary thumbnail image.
     */
    public function setPrimary(Product $product, ProductImage $image): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $product);

        $this->productService->setPrimaryImage($product, $image);

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Primary image updated.']);
        }

        return redirect()->back()->with('success', 'Primary image updated.');
    }

    /**
     * Reorder gallery image positions.
     */
    public function reorder(ReorderImagesRequest $request, Product $product): JsonResponse
    {
        Gate::authorize('update', $product);

        $orders = $request->input('orders', []);
        $this->productService->reorderImages($product, $orders);

        return response()->json(['message' => 'Image positions updated successfully.']);
    }

    /**
     * Delete an image and purge physical files.
     */
    public function destroy(ProductImage $image): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $image->product);

        $this->productService->deleteProductImage($image);

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Image deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Image deleted successfully.');
    }
}
