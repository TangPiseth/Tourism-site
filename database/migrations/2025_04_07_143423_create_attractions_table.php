<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('attractions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('province_id')->constrained()->onDelete('cascade');  // Foreign key referencing provinces
            $table->string('name');
            $table->string('type');  // Added type field
            $table->text('description');
            $table->decimal('entry_fee', 8, 2)->nullable();  // Added entry fee with 2 decimal places
            $table->string('opening_hours');  // Added opening hours field
            $table->string('image_path')->nullable();  // Image path for attraction images
            $table->decimal('visitor_rating', 3, 1)->nullable();  // Visitor rating with 1 decimal precision
            $table->text('tips')->nullable();  // Added tips field
            $table->timestamps();  // Created at and updated at timestamps
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attractions');
    }
};
