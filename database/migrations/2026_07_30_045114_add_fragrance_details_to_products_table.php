<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('gender', 30)->nullable()->after('is_active');
            $table->string('longevity', 50)->nullable()->after('gender');
            $table->text('fragrance_notes')->nullable()->after('longevity');
            $table->text('ingredients')->nullable()->after('fragrance_notes');
            $table->decimal('rating', 3, 1)->default(5.0)->after('ingredients');

            $table->index('gender');
            $table->index('longevity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['gender']);
            $table->dropIndex(['longevity']);

            $table->dropColumn(['gender', 'longevity', 'fragrance_notes', 'ingredients', 'rating']);
        });
    }
};
