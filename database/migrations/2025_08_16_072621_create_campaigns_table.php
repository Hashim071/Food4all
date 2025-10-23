<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCampaignsTable extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();

            // NGO who created the campaign
            $table->foreignId('ngo_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()
                ->constrained('categories')->nullOnDelete();

            // Basic info
            $table->string('title');
            $table->text('description')->nullable();

            // Meal info
            $table->enum('meal_type', ['breakfast', 'lunch', 'dinner']);

            // Date & time
            $table->date('serve_date');
            $table->time('start_time');
            $table->time('end_time');

            // Status
            $table->enum('status', ['pending', 'completed', 'closed'])->default('pending');

            // Add image column
            $table->string('image')->nullable(); // Column to store the image file path

            // Amount
            $table->decimal('amount', 10, 2)->default(0); // Amount for the campaign

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
}
