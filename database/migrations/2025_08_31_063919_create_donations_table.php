<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('all_donor_id')->constrained('all_donors')->cascadeOnDelete();
            $table->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $table->enum('donation_type', ['Food', 'Money']);
            $table->text('food_details')->nullable();
            $table->dateTime('expiry_time')->nullable();
            $table->enum('pickup_option', ['pickup', 'dropoff'])->nullable();
            $table->decimal('amount', 10, 2)->nullable();

            // Payment-related fields
            $table->enum('payment_method', ['cash', 'bank'])->default('cash');
            $table->string('bank_reference')->nullable();

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
