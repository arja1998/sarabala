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
        Schema::create('photography_sliders', function (Blueprint $table) {

            $table->id();

            $table->foreignId('photography_category_id')
                ->constrained('photography_categories')
                ->cascadeOnDelete();

            $table->string('title');

            $table->string('subtitle')->nullable();

            $table->string('button_text')->nullable();

            $table->string('button_url')->nullable();

            $table->string('image');

            $table->integer('sort_order')->default(0);

            $table->boolean('status')->default(1);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photography_sliders');
    }
};