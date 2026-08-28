<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banquet_page_images', function (Blueprint $table) {

            $table->id();

            $table->foreignId('banquet_page_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('image');

            $table->integer('serial')->default(1);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banquet_page_images');
    }
};