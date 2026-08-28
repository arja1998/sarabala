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
        Schema::create('banquet_pages', function (Blueprint $table) {

            $table->id();

            $table->string('title');

            $table->string('slug')->unique();

            $table->string('featured_image')->nullable();

            $table->text('short_description')->nullable();

            $table->longText('description')->nullable();

            $table->longText('terms_conditions')->nullable();

            $table->boolean('status')->default(1);

            $table->integer('serial')->default(1);

            /*
            |--------------------------------------------------------------------------
            | SEO
            |--------------------------------------------------------------------------
            */

            $table->string('meta_title')->nullable();

            $table->text('meta_keywords')->nullable();

            $table->text('meta_description')->nullable();

            $table->longText('schema_data')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banquet_pages');
    }
};