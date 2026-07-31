<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Domains\User\Models\Wishlist;
use App\Domains\Shop\Models\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /**
     * Display a listing of the customer's saved fragrances.
     */
    public function index(): View
    {
        $wishlistItems = Wishlist::where('user_id', auth()->id())
            ->with(['product.brand', 'product.images'])
            ->get();

        return view('shop.wishlist', compact('wishlistItems'));
    }

    /**
     * Add a product to the customer's wishlist.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $productId = (int) $request->input('product_id');
        $product = Product::find($productId);

        if (! $product->is_active) {
            return redirect()->back()->with('error', 'Archived fragrances cannot be wishlisted.');
        }

        Wishlist::firstOrCreate([
            'user_id'    => auth()->id(),
            'product_id' => $productId,
        ]);

        return redirect()->back()->with('success', 'Fragrance added to your wishlist.');
    }

    /**
     * Remove a product from the customer's wishlist.
     */
    public function destroy(int $productId): RedirectResponse
    {
        $wishlist = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->firstOrFail();

        \Illuminate\Support\Facades\Gate::authorize('delete', $wishlist);

        $wishlist->delete();

        return redirect()->back()->with('success', 'Fragrance removed from your wishlist.');
    }
}
