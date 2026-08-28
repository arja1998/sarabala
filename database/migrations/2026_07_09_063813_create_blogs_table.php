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
        Schema::create('blogs', function (Blueprint $table) {

            $table->id();

            $table->string('title');

            $table->string('slug')->unique();

            $table->string('image');

            $table->text('short_description');

            $table->longText('description');

            $table->string('author')->default('Admin');

            $table->date('publish_date');

            // SEO

            $table->string('meta_title')->nullable();

            $table->text('meta_keywords')->nullable();

            $table->text('meta_description')->nullable();

            $table->longText('schema_data')->nullable();

            // Settings

            $table->integer('serial')->default(1);

            $table->boolean('status')->default(1);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};