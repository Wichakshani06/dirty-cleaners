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
    \DB::table('users')->where('role', 'manager')->update(['role' => 'Manager']);
    \DB::table('users')->where('role', 'assistant')->update(['role' => 'Assistant']);
    \DB::table('users')->where('role', 'cashier')->update(['role' => 'Cashier']);
    \DB::table('users')->where('role', 'technician')->update(['role' => 'Technician']);
}
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
