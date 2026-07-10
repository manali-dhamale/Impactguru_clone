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
       Schema::table('donations', function (Blueprint $table) {
        // We make them nullable because they are empty when the donation is first created as 'pending'
        $table->string('payment_method')->nullable();
        $table->text('payment_response')->nullable(); 
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            // Drops the columns if the migration is rolled back
            $table->dropColumn(['payment_method', 'payment_response']);
        });
    }
};
