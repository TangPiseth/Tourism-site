<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Review;
use App\Models\Accommodation;

return new class extends Migration
{
    public function up()
    {
        // Update existing reviews to use polymorphic relationships
        $reviews = Review::all();
        
        foreach ($reviews as $review) {
            // Find the accommodation if it exists
            $accommodation = Accommodation::find($review->accommodation_id);
            
            if ($accommodation) {
                $review->update([
                    'reviewable_id' => $review->accommodation_id,
                    'reviewable_type' => Accommodation::class
                ]);
            }
        }
    }

    public function down()
    {
        // Not reversible
    }
};