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
        Schema::table('users', function (Blueprint $table) {
            // Automated Mail Alerts සඳහා (1 = on, 0 = off)
            $table->boolean('notifications')->default(1)->after('position'); 
            
            // Dark Interface Mode සඳහා ('dark' හෝ 'light')
            $table->string('theme')->default('dark')->after('notifications'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['notifications', 'theme']);
        });
    }
};