<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('florist_service_images', function (Blueprint $table) {

            $table->id();

            $table->foreignId('florist_service_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('image');

            $table->integer('serial')->default(1);

            $table->boolean('status')->default(1);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('florist_service_images');
    }
};