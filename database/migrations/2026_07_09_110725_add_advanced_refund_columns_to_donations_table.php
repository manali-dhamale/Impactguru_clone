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
        $table->string('donor_email')->nullable()->after('donor_name');

        // Tracking columns to easily calculate partial refunds later
        $table->decimal('refunded_amount', 10, 2)->default(0)->after('amount');
        $table->integer('refund_count')->default(0)->after('refunded_amount');
    });
}

    /**
     * Reverse the migrations.
     */
   public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn(['donor_email', 'refunded_amount', 'refund_count']);
        });
    }
};
