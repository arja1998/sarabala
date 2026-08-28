<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('makeup_package_items', function (Blueprint $table) {

            $table->id();

            $table->foreignId('package_id')
                  ->constrained('makeup_packages')
                  ->cascadeOnDelete();

            $table->string('brand_name');

            $table->decimal('price',10,2);

            $table->integer('sort_order')->default(0);

            $table->boolean('status')->default(1);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('makeup_package_items');
    }
};