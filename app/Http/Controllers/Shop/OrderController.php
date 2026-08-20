<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Domains\Orders\Services\OrderService;
use App\Domains\Shop\Services\CartService;
use App\Domains\Shop\Models\ProductVariant;
use App\Domains\User\Models\Address;
use App\Http\Controllers\Controller;
use App\Enums\PaymentMethod;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly CartService $cartService,
    ) {}

    /**
     * Display customer order history list, with searching/filtering.
     */
    public function index(Request $request): View
    {
        $userId = (int) auth()->id();
        $search = $request->query('search');

        $query = \App\Domains\Orders\Models\Order::where('user_id', $userId)
            ->with(['items.product.brand', 'items.product.images'])
            ->orderByDesc('created_at');

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        $orders = $query->get();

        return view('shop.orders.index', compact('orders', 'search'));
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

        Gate::authorize('view', $order);

        $whatsappUrl = null;
        if ($order->payment_method === \App\Enums\PaymentMethod::CashOnDelivery) {
            $whatsappUrl = $this->orderService->generateWhatsAppUrl($order);
        }

        return view('shop.orders.show', compact('order', 'whatsappUrl'));
    }

    /**
     * Display print-friendly luxury invoice view.
     */
    public function invoice(int $id): View
    {
        $order = $this->orderService->getOrderDetails($id);

        if (! $order) {
            abort(404, 'Order not found.');
        }

        Gate::authorize('print', $order);

        return view('shop.orders.invoice', compact('order'));
    }

    /**
     * Cancel own order where allowed by state transitions.
     */
    public function cancel(int $id): RedirectResponse
    {
        $order = $this->orderService->getOrderDetails($id);

        if (! $order) {
            abort(404, 'Order not found.');
        }

        Gate::authorize('cancel', $order);

        if (! $order->isCancellable()) {
            return redirect()->back()->with('error', 'This order is no longer cancellable.');
        }

        try {
            $this->orderService->updateOrderStatusAndPaymentStatus(
                $order,
                OrderStatus::Cancelled,
                $order->payment_status,
                'Cancelled by customer request.'
            );

            return redirect()->back()->with('success', 'Your order has been cancelled successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Could not cancel order: ' . $e->getMessage());
        }
    }

    /**
     * Re-add items from a historical order into the shopping cart.
     */
    public function buyAgain(int $id): RedirectResponse
    {
        $order = $this->orderService->getOrderDetails($id);

        if (! $order) {
            abort(404, 'Order not found.');
        }

        Gate::authorize('view', $order);

        $userId = (int) auth()->id();
        $addedCount = 0;
        $errors = [];

        foreach ($order->items as $item) {
            try {
                // Fetch variant and product fresh from database to verify active status and current price/stock
                $variant = ProductVariant::with('product')->find($item->variant_id);

                if (! $variant || ! $variant->is_active || ! $variant->product->is_active) {
                    $errors[] = "Fragrance '{$item->product_name}' is currently unavailable.";
                    continue;
                }

                $requestedQuantity = $item->quantity;

                // Enforce current inventory limits
                if ($variant->stock < $requestedQuantity) {
                    $requestedQuantity = $variant->stock;
                }

                if ($requestedQuantity <= 0) {
                    $errors[] = "Fragrance '{$item->product_name} ({$variant->name})' is out of stock.";
                    continue;
                }

                $this->cartService->add($userId, $variant->id, $requestedQuantity);
                $addedCount++;
            } catch (\Exception $e) {
                $errors[] = "Could not add '{$item->product_name}': " . $e->getMessage();
            }
        }

        if ($addedCount === 0) {
            return redirect()->back()->with('error', 'None of the items could be added back to your cart. ' . implode(' ', $errors));
        }

        if (! empty($errors)) {
            return redirect()->route('shop.cart.index')->with('warning', 'Some items were re-added. Issues: ' . implode(' ', $errors));
        }

        return redirect()->route('shop.cart.index')->with('success', 'All available items from this order have been added back to your cart!');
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

            $checkoutItems = [[
                'variant'  => $variant,
                'quantity' => (int) $quantity,
            ]];

            $pricingService = app(\App\Domains\Shop\Services\PricingService::class);
            $totals = $pricingService->calculateTotals($checkoutItems);

            $checkoutItems[0]['price'] = $pricingService->resolveUnitPrice($variant);
            $checkoutItems[0]['subtotal'] = $checkoutItems[0]['price'] * $checkoutItems[0]['quantity'];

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

        $paymentMethodInput = $request->input('payment_method');
        if ($paymentMethodInput === 'razorpay') {
            throw ValidationException::withMessages([
                'payment_method' => ['Razorpay is currently unavailable.'],
            ]);
        }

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

            if ($paymentMethod->requiresOnlinePayment()) {
                return redirect()->route('shop.payments.pay', $order->id);
            }

            if ($paymentMethod === PaymentMethod::CashOnDelivery) {
                $whatsappUrl = $this->orderService->generateWhatsAppUrl($order);
                return redirect()->route('shop.orders.show', $order->id)
                    ->with('success', "Order #{$order->order_number} has been placed successfully!")
                    ->with('whatsapp_url', $whatsappUrl);
            }

            return redirect()->route('shop.orders.show', $order->id)
                ->with('success', "Order #{$order->order_number} has been placed successfully!");

        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }
    }
}
