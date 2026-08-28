<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photography_package_features', function (Blueprint $table) {

            $table->id();

            $table->foreignId('photography_package_id')
                ->constrained('photography_packages')
                ->cascadeOnDelete();

            $table->text('feature');

            $table->integer('sort_order')->default(0);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photography_package_features');
    }
};