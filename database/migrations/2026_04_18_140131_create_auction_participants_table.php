<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auction_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('auction_id')->constrained()->cascadeOnDelete();
            $table->boolean('has_paid')->default(false);
            $table->string('payment_id')->nullable(); // For PayMongo transaction ID
            $table->timestamps();
            
            // A user can only join a specific auction once
            $table->unique(['user_id', 'auction_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auction_participants');
    }
};