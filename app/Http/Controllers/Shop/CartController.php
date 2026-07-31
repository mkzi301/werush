<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Domains\Shop\Services\CartService;
use App\Domains\Shop\Models\ProductVariant;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
    ) {}

    /**
     * Get active cart items and totals as JSON (for Cart Drawer sync).
     */
    public function index(Request $request): JsonResponse
    {
        if (auth()->check()) {
            $userId = (int) auth()->id();
            $items = $this->cartService->getItems($userId);
            $totals = $this->cartService->calculateTotals($userId);

            $mappedItems = $items->map(function ($item) {
                $price = $item->variant->price ?? $item->variant->product->sale_price ?? $item->variant->product->base_price;
                $image = $item->variant->product->primary_image?->thumbnail_url ?? asset('placeholder.png');

                return [
                    'id'           => $item->id,
                    'variant_id'   => $item->product_variant_id,
                    'variant_name' => $item->variant->name,
                    'product_name' => $item->variant->product->name,
                    'brand_name'   => $item->variant->product->brand->name ?? 'WeRush',
                    'sku'          => $item->variant->sku,
                    'price'        => (float) $price,
                    'quantity'     => $item->quantity,
                    'image'        => $image,
                    'stock'        => $item->variant->stock,
                    'subtotal'     => round(((float) $price) * $item->quantity, 2),
                ];
            });

            return response()->json([
                'items'  => $mappedItems,
                'totals' => $totals,
                'count'  => $mappedItems->sum('quantity'),
            ]);
        }

        // Guest session-backed cart mapping
        $sessionCart = session()->get('cart', []);
        $mappedItems = collect();
        $subtotal = 0.00;

        if (! empty($sessionCart)) {
            $variants = ProductVariant::with(['product.brand', 'product.images'])
                ->whereIn('id', array_keys($sessionCart))
                ->get();

            foreach ($variants as $variant) {
                $qty = (int) $sessionCart[$variant->id];
                $price = $variant->price ?? $variant->product->sale_price ?? $variant->product->base_price;
                $itemSubtotal = ((float) $price) * $qty;
                $subtotal += $itemSubtotal;

                $image = $variant->product->primary_image?->thumbnail_url ?? asset('placeholder.png');

                $mappedItems->push([
                    'id'           => $variant->id,
                    'variant_id'   => $variant->id,
                    'variant_name' => $variant->name,
                    'product_name' => $variant->product->name,
                    'brand_name'   => $variant->product->brand->name ?? 'WeRush',
                    'sku'          => $variant->sku,
                    'price'        => (float) $price,
                    'quantity'     => $qty,
                    'image'        => $image,
                    'stock'        => $variant->stock,
                    'subtotal'     => round($itemSubtotal, 2),
                ]);
            }
        }

        $discount = 0.00;
        $tax = round(($subtotal - $discount) * 0.18, 2);
        $shipping = ($subtotal > 0 && $subtotal < 5000) ? 250.00 : 0.00;
        $grandTotal = $subtotal + $tax + $shipping;

        return response()->json([
            'items'  => $mappedItems,
            'totals' => [
                'subtotal'    => $subtotal,
                'discount'    => $discount,
                'tax'         => $tax,
                'shipping'    => $shipping,
                'grand_total' => $grandTotal,
            ],
            'count'  => $mappedItems->sum('quantity'),
        ]);
    }

    /**
     * Add a variant item to the customer's cart.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'product_variant_id' => ['required', 'integer'],
            'quantity'           => ['required', 'integer', 'min:1'],
        ]);

        $variantId = (int) $request->input('product_variant_id');
        $quantity = (int) $request->input('quantity');

        try {
            $variant = ProductVariant::with('product')->find($variantId);
            if (! $variant || ! $variant->is_active || ! $variant->product->is_active) {
                throw ValidationException::withMessages([
                    'product_variant_id' => 'Selected fragrance is currently unavailable.',
                ]);
            }

            if ($variant->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Only {$variant->stock} units are available in stock.",
                ]);
            }

            if (auth()->check()) {
                $userId = (int) auth()->id();
                $this->cartService->add($userId, $variantId, $quantity);
            } else {
                $cart = session()->get('cart', []);
                $currentQty = $cart[$variantId] ?? 0;
                $newQty = $currentQty + $quantity;

                if ($variant->stock < $newQty) {
                    throw ValidationException::withMessages([
                        'quantity' => "Cannot request {$newQty} units. Only {$variant->stock} in stock.",
                    ]);
                }

                $cart[$variantId] = $newQty;
                session()->put('cart', $cart);
            }

            if ($request->wantsJson()) {
                return response()->json(['message' => 'Fragrance added to cart successfully.']);
            }

            return redirect()->back()->with('success', 'Fragrance added to your shopping cart.');
        } catch (ValidationException $e) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $e->errors()], 422);
            }
            return redirect()->back()->withErrors($e->errors());
        }
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, int $variantId): RedirectResponse|JsonResponse
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $quantity = (int) $request->input('quantity');

        try {
            if (auth()->check()) {
                $userId = (int) auth()->id();
                $cartItem = \App\Domains\Shop\Models\CartItem::where('user_id', $userId)
                    ->where('product_variant_id', $variantId)
                    ->firstOrFail();

                \Illuminate\Support\Facades\Gate::authorize('update', $cartItem);

                $this->cartService->update($userId, $variantId, $quantity);
            } else {
                $cart = session()->get('cart', []);
                if (! isset($cart[$variantId])) {
                    abort(404);
                }

                $variant = ProductVariant::findOrFail($variantId);
                if ($quantity > 0 && $variant->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => "Cannot request {$quantity} units. Only {$variant->stock} in stock.",
                    ]);
                }

                if ($quantity <= 0) {
                    unset($cart[$variantId]);
                } else {
                    $cart[$variantId] = $quantity;
                }
                session()->put('cart', $cart);
            }

            if ($request->wantsJson()) {
                return response()->json(['message' => 'Cart quantity updated successfully.']);
            }

            return redirect()->back()->with('success', 'Cart updated successfully.');
        } catch (ValidationException $e) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $e->errors()], 422);
            }
            return redirect()->back()->withErrors($e->errors());
        }
    }

    /**
     * Remove item from cart.
     */
    public function destroy(Request $request, int $variantId): RedirectResponse|JsonResponse
    {
        if (auth()->check()) {
            $userId = (int) auth()->id();
            $cartItem = \App\Domains\Shop\Models\CartItem::where('user_id', $userId)
                ->where('product_variant_id', $variantId)
                ->firstOrFail();

            \Illuminate\Support\Facades\Gate::authorize('delete', $cartItem);

            $this->cartService->remove($userId, $variantId);
        } else {
            $cart = session()->get('cart', []);
            if (isset($cart[$variantId])) {
                unset($cart[$variantId]);
                session()->put('cart', $cart);
            }
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Fragrance removed from cart.']);
        }

        return redirect()->back()->with('success', 'Fragrance removed from your cart.');
    }
}
