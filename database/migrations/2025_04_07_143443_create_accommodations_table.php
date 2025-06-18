<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('accommodations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('province_id')->constrained()->onDelete('cascade');  // Foreign key referencing provinces
        $table->string('name');
        $table->text('description');
        $table->decimal('price_per_night', 8, 2);  // Price per night with 2 decimal places
        $table->decimal('rating', 3, 1)->nullable();  // Rating field, with 1 decimal precision
        $table->text('amenities');  // List of amenities (e.g., Free Wi-Fi, Pool, Spa, etc.)
        $table->string('image_path')->nullable();  // Path to accommodation image
        $table->text('tips')->nullable();  // Tips for booking or staying at the accommodation
        $table->timestamps();  // Created at and updated at timestamps
    });    
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accommodations');
    }
};
