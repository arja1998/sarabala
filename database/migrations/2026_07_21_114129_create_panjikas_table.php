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
        Schema::create('panjikas', function (Blueprint $table) {

            $table->id();

            // Basic Information
            $table->string('title');
            $table->string('slug')->unique();

            // Banner
            $table->string('banner_title');
            $table->longText('banner_description')->nullable();

            // Featured Banner Image
            $table->string('featured_image')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();

            // Schema
            $table->longText('schema_data')->nullable();

            // Sorting
            $table->integer('serial')->default(1);

            // Status
            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('panjikas');
    }
};