<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Relationships
            $table->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete(); // which campaign
            $table->foreignId('donor_id')->constrained('users')->cascadeOnDelete();        // who booked (donor)

            // Booking details
            $table->unsignedInteger('servings')->default(1);
            $table->string('contact')->nullable();
            $table->text('notes')->nullable();

            // Status flow
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])
                ->default('pending');

            // Audit
            $table->timestamp('booked_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
