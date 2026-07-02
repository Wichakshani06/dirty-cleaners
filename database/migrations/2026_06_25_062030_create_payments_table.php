<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
    public function up()
{
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('booking_id'); // Booking එකට Link කරන්න
        $table->decimal('amount', 10, 2);
        $table->string('status')->default('pending'); // 'paid' හෝ 'pending'
        $table->timestamps();

        // Booking table එකත් එක්ක connect කිරීම
        $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
