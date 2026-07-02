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
    Schema::create('vehicles', function (Blueprint $table) {
        $table->id();
        $table->string('reg_no')->unique(); // වාහන අංකය
        $table->string('make');            // නිෂ්පාදකයා (Toyota, Honda)
        $table->string('model');           // මාදිලිය (Corolla, Civic)
        $table->integer('year');           // නිෂ්පාදිත වර්ෂය
        $table->string('color')->nullable(); // වර්ණය
        $table->string('owner_name');      // අයිතිකරුගේ නම
        $table->string('owner_phone')->nullable();     // අයිතිකරුගේ දුරකථන අංකය
        $table->timestamps();              // created_at සහ updated_at
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
