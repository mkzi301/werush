<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('orders')
            ->where('payment_method', 'whatsapp')
            ->update(['payment_method' => 'cod']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('orders')
            ->whereIn('id', [6, 7])
            ->update(['payment_method' => 'whatsapp']);
    }
};
