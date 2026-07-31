<?php

declare(strict_types=1);

use App\Domains\Inventory\Models\InventoryMovement;
use App\Domains\Inventory\Models\InventoryReservation;
use App\Domains\Inventory\Services\InventoryService;
use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\ProductVariant;
use App\Enums\InventoryMovementType;
use App\Enums\ReservationStatus;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Validation\ValidationException;

function seedInventoryVariant(int $stock = 20, int $reserved = 0, int $threshold = 5): ProductVariant
{
    $category = Category::create(['name' => 'Oud Collection', 'slug' => 'oud-collection']);
    $brand = Brand::create(['name' => 'WeRush', 'slug' => 'werush']);
    $product = Product::create([
        'category_id' => $category->id,
        'brand_id'    => $brand->id,
        'name'        => 'Royal Amber Oud',
        'slug'        => 'royal-amber-oud-' . uniqid(),
        'sku'         => 'WR-ROU-' . uniqid(),
        'base_price'  => 12500.00,
        'is_active'   => true,
    ]);

    return ProductVariant::create([
        'product_id'          => $product->id,
        'name'                => '100ml',
        'sku'                 => 'WR-ROU-100-' . uniqid(),
        'price'               => 12500.00,
        'stock'               => $stock,
        'stock_quantity'      => $stock,
        'reserved_quantity'   => $reserved,
        'low_stock_threshold' => $threshold,
        'allow_backorders'    => false,
        'track_inventory'     => true,
        'is_active'           => true,
    ]);
}

test('available stock computes stock_quantity minus reserved_quantity accurately', function () {
    $variant = seedInventoryVariant(stock: 15, reserved: 3);

    expect($variant->available_stock)->toBe(12);
    expect($variant->isLowStock())->toBeFalse();
    expect($variant->isOutOfStock())->toBeFalse();

    $variant->update(['reserved_quantity' => 12]); // Available: 3, threshold: 5
    expect($variant->fresh()->available_stock)->toBe(3);
    expect($variant->fresh()->isLowStock())->toBeTrue();
    expect($variant->fresh()->isOutOfStock())->toBeFalse();

    $variant->update(['reserved_quantity' => 15]); // Available: 0
    expect($variant->fresh()->available_stock)->toBe(0);
    expect($variant->fresh()->isLowStock())->toBeFalse();
    expect($variant->fresh()->isOutOfStock())->toBeTrue();
});

test('inventory service reserves stock atomically for 15 minutes', function () {
    $variant = seedInventoryVariant(stock: 10, reserved: 0);
    $user = User::factory()->create();

    /** @var InventoryService $service */
    $service = app(InventoryService::class);

    $reservation = $service->reserveInventory($variant->id, 2, $user->id, null);

    expect($reservation)->toBeInstanceOf(InventoryReservation::class);
    expect($reservation->status)->toBe(ReservationStatus::Active);
    expect($reservation->quantity)->toBe(2);
    expect($reservation->expires_at->isAfter(now()->addMinutes(14)))->toBeTrue();

    // Assert database values
    expect($variant->fresh()->reserved_quantity)->toBe(2);
    expect($variant->fresh()->available_stock)->toBe(8);

    // Assert movement audit log
    $this->assertDatabaseHas('inventory_movements', [
        'product_variant_id' => $variant->id,
        'movement_type'      => InventoryMovementType::Reservation->value,
        'quantity_changed'   => 2,
    ]);
});

test('overselling prevention blocks reservation when requested quantity exceeds available stock', function () {
    $variant = seedInventoryVariant(stock: 3, reserved: 2); // Available stock = 1

    /** @var InventoryService $service */
    $service = app(InventoryService::class);

    $this->expectException(ValidationException::class);
    $service->reserveInventory($variant->id, 2, null, 'guest-session-123');
});

test('artisan cleanup command finds and releases expired reservations', function () {
    $variant = seedInventoryVariant(stock: 10, reserved: 4);

    // Create an expired active reservation
    $expiredReservation = InventoryReservation::create([
        'user_id'            => null,
        'session_id'         => 'expired-session-xyz',
        'product_variant_id' => $variant->id,
        'quantity'           => 4,
        'expires_at'         => now()->subMinute(),
        'status'             => ReservationStatus::Active->value,
    ]);

    expect($variant->fresh()->available_stock)->toBe(6);

    // Run cleanup command
    Artisan::call('inventory:cleanup');

    expect($expiredReservation->fresh()->status)->toBe(ReservationStatus::Expired);
    expect($variant->fresh()->reserved_quantity)->toBe(0);
    expect($variant->fresh()->available_stock)->toBe(10);
});

test('admin stock adjustment updates stock and logs movement audit record', function () {
    $variant = seedInventoryVariant(stock: 10, reserved: 0);

    $admin = User::factory()->create([
        'status' => UserStatus::Active->value,
        'role'   => 'admin',
    ]);

    /** @var InventoryService $service */
    $service = app(InventoryService::class);

    $service->adjustStock(
        $variant->id,
        25,
        InventoryMovementType::Restock,
        'Warehouse restock delivery from Paris',
        $admin->id
    );

    expect($variant->fresh()->stock_quantity)->toBe(25);
    expect($variant->fresh()->available_stock)->toBe(25);

    $this->assertDatabaseHas('inventory_movements', [
        'product_variant_id' => $variant->id,
        'previous_stock'     => 10,
        'new_stock'          => 25,
        'quantity_changed'   => 15,
        'movement_type'      => InventoryMovementType::Restock->value,
        'admin_user_id'      => $admin->id,
    ]);
});

test('unauthorized users cannot access admin inventory dashboard', function () {
    $customer = User::factory()->create([
        'status' => UserStatus::Active->value,
        'role'   => 'customer',
    ]);

    $response = $this->actingAs($customer)->get(route('admin.inventory.index'));
    $response->assertStatus(403);
});

test('admin can access inventory dashboard and view metrics', function () {
    $admin = User::factory()->create([
        'status'            => UserStatus::Active->value,
        'email_verified_at' => now(),
        'role'              => 'admin',
    ]);

    $response = $this->actingAs($admin)->get(route('admin.inventory.index'));
    $response->assertStatus(200);
    $response->assertSee('Inventory Control Center');
});
