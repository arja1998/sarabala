<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('makeup_contents', function (Blueprint $table) {

            $table->id();

            $table->string('title');

            $table->text('description_1')->nullable();

            $table->text('description_2')->nullable();

            $table->text('description_3')->nullable();

            $table->text('description_4')->nullable();

            $table->string('book_button_text')->default('Book Now');

            $table->string('book_button_link')->nullable();

            $table->string('call_button_text')->default('Request Call');

            $table->string('call_number')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('makeup_contents');
    }
};