<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateReviewsTableForPolymorphicRelationships extends Migration
{
    public function up()
    {
        Schema::table('reviews', function (Blueprint $table) {
            // Remove existing accommodation_id
            $table->dropForeign(['accommodation_id']);
            $table->dropColumn('accommodation_id');
            
            // Add polymorphic columns
            $table->unsignedBigInteger('reviewable_id')->nullable();
            $table->string('reviewable_type')->nullable();
        });
    }

    public function down()
    {
        Schema::table('reviews', function (Blueprint $table) {
            // Reverse the changes
            $table->dropColumn(['reviewable_id', 'reviewable_type']);
            
            // Re-add accommodation_id
            $table->foreignId('accommodation_id')->nullable()->constrained()->onDelete('cascade');
        });
    }
}