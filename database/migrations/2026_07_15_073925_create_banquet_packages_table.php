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
        Schema::create('banquet_packages', function (Blueprint $table) {

            $table->id();

            $table->foreignId('banquet_page_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');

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
        Schema::dropIfExists('banquet_packages');
    }
};