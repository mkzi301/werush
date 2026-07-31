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
            $table->string('status', 20)->default('active')->after('is_active')->index();
            $table->string('fragrance_family', 100)->nullable()->after('gender');
            $table->string('concentration', 50)->nullable()->after('fragrance_family');
            $table->string('projection', 100)->nullable()->after('longevity');
            $table->string('occasion', 100)->nullable()->after('projection');
            $table->string('season', 100)->nullable()->after('occasion');
            $table->string('country_of_origin', 100)->nullable()->after('season');
            $table->text('top_notes')->nullable()->after('fragrance_notes');
            $table->text('heart_notes')->nullable()->after('top_notes');
            $table->text('base_notes')->nullable()->after('heart_notes');
            $table->text('how_to_use')->nullable()->after('ingredients');
            $table->boolean('is_new_arrival')->default(false)->after('is_featured')->index();
            $table->boolean('is_best_seller')->default(false)->after('is_new_arrival')->index();
            $table->string('og_image')->nullable()->after('meta_description');
            $table->string('canonical_url')->nullable()->after('og_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'fragrance_family',
                'concentration',
                'projection',
                'occasion',
                'season',
                'country_of_origin',
                'top_notes',
                'heart_notes',
                'base_notes',
                'how_to_use',
                'is_new_arrival',
                'is_best_seller',
                'og_image',
                'canonical_url',
            ]);
        });
    }
};
