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
    Schema::create('refunds', function (Blueprint $table) {
        $table->id();
        // Relationships
        $table->foreignId('donation_id')->constrained()->onDelete('cascade');
        $table->foreignId('campaign_id')->constrained()->onDelete('cascade');

        // User & Context Data
        $table->string('donor_email')->nullable();
        $table->decimal('total_donation_amount', 10, 2);
        $table->decimal('refund_amount', 10, 2);
        $table->text('refund_reason');
        $table->text('payment_response')->nullable(); 

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};
