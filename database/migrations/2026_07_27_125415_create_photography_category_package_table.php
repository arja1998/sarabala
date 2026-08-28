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
        Schema::create('photography_category_package', function (Blueprint $table) {

            $table->id();

            $table->foreignId('photography_category_id')
                ->constrained('photography_categories')
                ->cascadeOnDelete();

            $table->foreignId('photography_package_id')
                ->constrained('photography_packages')
                ->cascadeOnDelete();

            $table->timestamps();

$table->unique(
    ['photography_category_id', 'photography_package_id'],
    'photo_cat_pkg_unique'
);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photography_category_package');
    }
};