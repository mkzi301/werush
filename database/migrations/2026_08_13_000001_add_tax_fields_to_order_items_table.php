<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('tax_rate', 5, 2)->default(18.00)->after('subtotal');
            $table->decimal('tax_amount', 10, 2)->default(0.00)->after('tax_rate');
        });

        // Safe chunked backfill of historical data based on 18% hard-coded tax
        DB::table('order_items')->orderBy('id')->chunk(100, function ($items) {
            foreach ($items as $item) {
                DB::table('order_items')
                    ->where('id', $item->id)
                    ->update([
                        'tax_rate' => 18.00,
                        'tax_amount' => round((float) $item->subtotal * 0.18, 2),
                    ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['tax_rate', 'tax_amount']);
        });
    }
};
