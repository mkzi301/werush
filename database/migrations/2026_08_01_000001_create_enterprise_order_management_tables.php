<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update orders table with enterprise columns
        Schema::table('orders', function (Blueprint $table) {
            $table->string('invoice_number', 50)->nullable()->unique()->after('order_number');
            $table->string('courier', 50)->nullable()->after('notes');
            $table->string('tracking_number', 100)->nullable()->after('courier');
            $table->text('internal_notes')->nullable()->after('tracking_number');
        });

        // 2. Create order_histories table
        Schema::create('order_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status', 20);
            $table->string('to_status', 20);
            $table->string('from_payment_status', 20)->nullable();
            $table->string('to_payment_status', 20)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('order_id');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_histories');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'invoice_number',
                'courier',
                'tracking_number',
                'internal_notes',
            ]);
        });
    }
};
