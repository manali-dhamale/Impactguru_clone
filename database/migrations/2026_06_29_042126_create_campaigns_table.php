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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            
            // This links the campaign directly to the user who created it
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            
            // Campaign specifics
            $table->string('title');
            $table->string('patient_name');
            $table->decimal('target_amount', 15, 2);
            $table->text('story');
            $table->string('banner_image');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
