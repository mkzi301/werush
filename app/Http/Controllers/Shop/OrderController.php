<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Domains\Orders\Services\OrderService;
use App\Domains\Shop\Services\CartService;
use App\Domains\Shop\Models\ProductVariant;
use App\Domains\User\Models\Address;
use App\Http\Controllers\Controller;
use App\Enums\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly CartService $cartService,
    ) {}

    /**
     * Display customer order history list.
     */
    public function index(): View
    {
        $orders = $this->orderService->getCustomerOrders((int) auth()->id());

        return view('shop.orders.index', compact('orders'));
    }

    /**
     * Display a specific order details.
     */
    public function show(int $id): View
    {
        $order = $this->orderService->getOrderDetails($id);

        if (! $order) {
            abort(404, 'Order not found.');
        }

        \Illuminate\Support\Facades\Gate::authorize('view', $order);

        return view('shop.orders.show', compact('order'));
    }

    /**
     * Display checkout options & address selection page.
     */
    public function checkout(Request $request): View|RedirectResponse
    {
        $userId = (int) auth()->id();
        $addresses = Address::where('user_id', $userId)->get();

        // 1. Check if Buy Now flow
        $variantId = $request->query('variant_id');
        $quantity = $request->query('quantity');

        if ($variantId && $quantity) {
            $variant = ProductVariant::with('product.brand', 'product.images')->find((int) $variantId);
            if (! $variant || ! $variant->is_active || ! $variant->product->is_active) {
                return redirect()->route('shop.products.index')->with('error', 'Selected perfume variant is not available.');
            }

            $price = $variant->price ?? $variant->product->sale_price ?? $variant->product->base_price;
            $subtotal = ((float) $price) * (int) $quantity;
            $tax = round($subtotal * 0.18, 2);
            $shipping = ($subtotal >= 5000) ? 0.00 : 250.00;
            $grandTotal = $subtotal + $tax + $shipping;

            $checkoutItems = [[
                'variant'  => $variant,
                'quantity' => (int) $quantity,
                'price'    => $price,
                'subtotal' => $subtotal,
            ]];

            $totals = [
                'subtotal'    => $subtotal,
                'discount'    => 0.00,
                'tax'         => $tax,
                'shipping'    => $shipping,
                'grand_total' => $grandTotal,
            ];

            return view('shop.checkout', compact('addresses', 'checkoutItems', 'totals', 'variantId', 'quantity'));
        }

        // 2. Standard Cart Checkout flow
        $cartItems = $this->cartService->getItems($userId);
        if ($cartItems->isEmpty()) {
            return redirect()->route('shop.products.index')->with('error', 'Your shopping cart is empty.');
        }

        $checkoutItems = $cartItems->map(function ($item) {
            $price = $item->variant->price ?? $item->variant->product->sale_price ?? $item->variant->product->base_price;
            return [
                'variant'  => $item->variant,
                'quantity' => $item->quantity,
                'price'    => $price,
                'subtotal' => ((float) $price) * $item->quantity,
            ];
        });

        $totals = $this->cartService->calculateTotals($userId);

        return view('shop.checkout', compact('addresses', 'checkoutItems', 'totals'));
    }

    /**
     * Handle checkout order placement submission.
     */
    public function placeOrder(Request $request): RedirectResponse
    {
        $request->validate([
            'address_id'     => ['required', 'integer'],
            'payment_method' => ['required', 'string', 'in:cod,razorpay'],
            'notes'          => ['nullable', 'string', 'max:500'],
            'variant_id'     => ['nullable', 'integer'],
            'quantity'       => ['nullable', 'integer', 'min:1'],
        ]);

        $user = $request->user();
        $addressId = (int) $request->input('address_id');
        $paymentMethod = PaymentMethod::from($request->input('payment_method'));
        $notes = $request->input('notes');

        // Buy Now / Direct Checkout parameters
        $variantId = $request->input('variant_id') ? (int) $request->input('variant_id') : null;
        $quantity = $request->input('quantity') ? (int) $request->input('quantity') : null;

        try {
            if ($variantId && $quantity) {
                // Execute Direct Direct Order
                $order = $this->orderService->placeDirectOrder($user, $variantId, $quantity, $addressId, $paymentMethod, $notes);
            } else {
                // Execute standard Cart Order
                $order = $this->orderService->placeOrderFromCart($user, $addressId, $paymentMethod, $notes);
            }

            \App\Services\ActivityLoggerService::log('order_placement', $user->id, "Placed order #{$order->order_number}");

            return redirect()->route('shop.orders.show', $order->id)
                ->with('success', "Order #{$order->order_number} has been placed successfully!");

        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }
    }
}
