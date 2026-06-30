<?php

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
            $table->foreignId('olfactory_family_id')->nullable()->constrained('olfactory_families')->nullOnDelete();
            $table->enum('intensity', ['light', 'medium', 'strong'])->default('medium');
            $table->string('volume')->nullable();
            $table->text('story')->nullable();
            $table->json('notes')->nullable();
            $table->string('concentration')->nullable();
            $table->integer('longevity')->nullable();
            $table->integer('sillage')->nullable();
            $table->boolean('is_limited_edition')->default(false);
            $table->boolean('is_bestseller')->default(false);
            $table->boolean('is_new_arrival')->default(false);
            $table->string('gender')->nullable();
            $table->string('season')->nullable();
            $table->decimal('original_price', 10, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['olfactory_family_id']);
            $table->dropColumn([
                'olfactory_family_id',
                'intensity',
                'volume',
                'story',
                'notes',
                'concentration',
                'longevity',
                'sillage',
                'is_limited_edition',
                'is_bestseller',
                'is_new_arrival',
                'gender',
                'season',
                'original_price'
            ]);
        });
    }
};
