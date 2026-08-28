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
        Schema::create('catering_package_prices', function (Blueprint $table) {

            $table->id();

            $table->foreignId('catering_package_id')
                ->constrained('catering_packages')
                ->cascadeOnDelete();

            $table->string('guest_range');

            $table->decimal('price', 10, 2);

            $table->integer('sort_order')->default(0);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catering_package_prices');
    }
};