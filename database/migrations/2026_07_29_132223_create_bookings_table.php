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
    Schema::create('bookings', function (Blueprint $table) {

        $table->id();

        // Service Details
        $table->string('service_category');
        $table->string('sub_category')->nullable();
        $table->string('package_name')->nullable();

        // Event Details
        $table->date('event_date');
        $table->time('event_time')->nullable();

        // Guest Information
        $table->string('full_name');
        $table->string('phone');
        $table->string('email');
        $table->text('address');

        // Verification
        $table->string('identity_proof')->nullable();
        $table->boolean('gst_required')->default(false);

        // Admin
        $table->enum('status', [
            'Pending',
            'Confirmed',
            'Cancelled'
        ])->default('Pending');

        $table->text('admin_note')->nullable();

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
