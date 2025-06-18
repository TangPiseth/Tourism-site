<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('provinces', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description');
        $table->string('image_path')->nullable();
        $table->string('slug')->unique();
        $table->text('highlights')->nullable();
        $table->text('climate_change_impact')->nullable();
        $table->float('visitor_rating', 3, 2)->nullable();
        $table->string('weather')->nullable();
        $table->text('travel_tips')->nullable();
        $table->text('transportation_options')->nullable();
        $table->text('local_cuisine')->nullable();
        $table->text('cultural_events')->nullable();
        $table->text('safety_tips')->nullable();
        $table->string('emergency_numbers')->nullable();
        $table->string('local_language')->nullable();
        $table->integer('population')->nullable();
        $table->timestamps();
    });
    
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provinces');
    }
};
