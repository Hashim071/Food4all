<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');                   // Category name
            $table->text('description')->nullable();  // Optional details
            $table->string('icon')->nullable();       // e.g., "ph-utensils"
            $table->string('image')->nullable();      // Optional banner/thumb
            $table->boolean('is_active')->default(true); // Active/Inactive
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
}
