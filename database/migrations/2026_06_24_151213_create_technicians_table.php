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
    Schema::create('technicians', function (Blueprint $table) {
        $table->id('technician_id');
        $table->string('name');
        $table->string('contact');
        $table->string('email')->unique();
        $table->string('specialization'); // e.g., Mechanical, Electrical, Hybrid Expert
        $table->string('status')->default('Available'); // Available, On Duty, Leave
        $table->string('profile_photo')->nullable(); // Photo එක සේව් කරන්න පාත් එක
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('technicians');
    }
};
