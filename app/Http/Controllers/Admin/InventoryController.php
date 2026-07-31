<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Inventory\Models\InventoryMovement;
use App\Domains\Inventory\Models\InventoryReservation;
use App\Domains\Inventory\Repositories\Contracts\InventoryRepositoryInterface;
use App\Domains\Inventory\Services\InventoryService;
use App\Domains\Shop\Models\ProductVariant;
use App\Enums\InventoryMovementType;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService,
        private readonly InventoryRepositoryInterface $inventoryRepository,
    ) {}

    /**
     * Display the Admin Inventory Dashboard with metrics and recent history.
     */
    public function index(): View
    {
        $variants = ProductVariant::with(['product.brand'])->get();

        $totalInventory = $variants->sum('stock_quantity');
        $reservedUnits = $variants->sum('reserved_quantity');
        
        $lowStockVariants = $variants->filter(fn ($v) => $v->isLowStock());
        $outOfStockVariants = $variants->filter(fn ($v) => $v->isOutOfStock());

        $todayStockChanges = InventoryMovement::whereDate('created_at', today())->sum('quantity_changed');

        $recentMovements = $this->inventoryRepository->getMovementHistory(null, 15);
        $latestReservations = InventoryReservation::with(['user', 'variant.product', 'order'])
            ->orderByDesc('created_at')
            ->limit(15)
            ->get();

        return view('admin.inventory.index', compact(
            'totalInventory',
            'reservedUnits',
            'lowStockVariants',
            'outOfStockVariants',
            'todayStockChanges',
            'recentMovements',
            'latestReservations',
            'variants'
        ));
    }

    /**
     * Display form to adjust stock for a variant.
     */
    public function adjustForm(): View
    {
        $variants = ProductVariant::with(['product.brand'])
            ->where('is_active', true)
            ->get();

        $movementTypes = [
            InventoryMovementType::Restock->value          => 'Restock (Add Stock)',
            InventoryMovementType::AdminAdjustment->value  => 'Manual Adjustment',
            InventoryMovementType::Damaged->value          => 'Damaged / Lost Stock',
            InventoryMovementType::Manual->value           => 'Inventory Audit Correction',
        ];

        return view('admin.inventory.adjust', compact('variants', 'movementTypes'));
    }

    /**
     * Store admin inventory adjustment.
     */
    public function storeAdjustment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_variant_id' => ['required', 'exists:product_variants,id'],
            'new_stock_quantity' => ['required', 'integer', 'min:0'],
            'movement_type'      => ['required', new Enum(InventoryMovementType::class)],
            'reason'             => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $type = InventoryMovementType::from($validated['movement_type']);

        $this->inventoryService->adjustStock(
            (int) $validated['product_variant_id'],
            (int) $validated['new_stock_quantity'],
            $type,
            $validated['reason'],
            (int) auth()->id()
        );

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Stock level adjusted and movement audit log recorded successfully.');
    }

    /**
     * Display movement audit log history.
     */
    public function movements(): View
    {
        $movements = $this->inventoryRepository->getMovementHistory(null, 100);

        return view('admin.inventory.movements', compact('movements'));
    }

    /**
     * Display reservations history.
     */
    public function reservations(): View
    {
        $reservations = InventoryReservation::with(['user', 'variant.product', 'order'])
            ->orderByDesc('created_at')
            ->limit(100)
            ->get();

        return view('admin.inventory.reservations', compact('reservations'));
    }
}
