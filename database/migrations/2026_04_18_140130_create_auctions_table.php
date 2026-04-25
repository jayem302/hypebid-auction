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
        Schema::create('auctions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            
            $table->string('title');
            $table->text('description');
            $table->string('category')->nullable(); // Added Category Field
            $table->string('location')->nullable(); 
            
            // Pricing
            $table->decimal('estimated_price', 10, 2);
            $table->decimal('starting_bid', 10, 2); 
            $table->decimal('current_bid', 10, 2)->default(0);
            
            // Image and Status
            $table->json('images')->nullable(); 
            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time');
            $table->string('status')->default('pending'); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
};