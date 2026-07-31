<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->integer('stock_quantity')->default(0)->after('stock');
            $table->integer('reserved_quantity')->default(0)->after('stock_quantity');
            $table->integer('low_stock_threshold')->default(5)->after('reserved_quantity');
            $table->boolean('allow_backorders')->default(false)->after('low_stock_threshold');
            $table->boolean('track_inventory')->default(true)->after('allow_backorders');
        });

        // Copy existing stock values to stock_quantity
        DB::table('product_variants')->update([
            'stock_quantity' => DB::raw('stock'),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn([
                'stock_quantity',
                'reserved_quantity',
                'low_stock_threshold',
                'allow_backorders',
                'track_inventory',
            ]);
        });
    }
};
