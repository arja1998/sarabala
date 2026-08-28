<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('florist_services', function (Blueprint $table) {

            $table->id();

            $table->foreignId('florist_page_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('title');

            $table->longText('description')->nullable();

            $table->string('button_text')->default('Book Now');

            $table->string('button_link')->nullable();

            $table->string('image')->nullable();

            $table->integer('serial')->default(1);

            $table->boolean('status')->default(1);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('florist_services');
    }
};