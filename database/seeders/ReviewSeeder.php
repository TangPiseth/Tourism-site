<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Accommodation;
use App\Models\Province;
use App\Models\Attraction;
use Faker\Factory as Faker;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        
        // 1. Seed reviews for provinces
        $provinces = Province::all();
        foreach ($provinces as $province) {
            for ($i = 0; $i < 8; $i++) { // 8 reviews per province
                Review::create([
                    'reviewable_id' => $province->id,
                    'reviewable_type' => Province::class,
                    'user_name' => $faker->name,
                    'rating' => $faker->numberBetween(3, 5),
                    'content' => $this->getProvinceReviewContent($province, $faker)
                ]);
            }
        }

        // 2. Seed reviews for accommodations
        $accommodations = Accommodation::all();
        foreach ($accommodations as $accommodation) {
            for ($i = 0; $i < 8; $i++) { // 8 reviews per accommodation
                Review::create([
                    'reviewable_id' => $accommodation->id,
                    'reviewable_type' => Accommodation::class,
                    'user_name' => $faker->name,
                    'rating' => $faker->numberBetween(3, 5),
                    'content' => $this->getAccommodationReviewContent($accommodation, $faker)
                ]);
            }
        }

        // 3. Seed reviews for attractions
        $attractions = Attraction::all();
        foreach ($attractions as $attraction) {
            for ($i = 0; $i < 8; $i++) { // 8 reviews per attraction
                Review::create([
                    'reviewable_id' => $attraction->id,
                    'reviewable_type' => Attraction::class,
                    'user_name' => $faker->name,
                    'rating' => $faker->numberBetween(3, 5),
                    'content' => $this->getAttractionReviewContent($attraction, $faker)
                ]);
            }
        }
    }

    private function getProvinceReviewContent(Province $province, $faker): string
    {
        $templates = [
            "Visited {$province->name} last month and loved it! {$faker->sentence(10)}",
            "{$province->name} has amazing culture and food. {$faker->sentence(8)}",
            "The people in {$province->name} are so friendly. {$faker->sentence(12)}",
            "Would definitely return to {$province->name}. {$faker->sentence(15)}",
            "The landscapes in {$province->name} are breathtaking. {$faker->sentence(9)}",
            "{$province->name} offers a perfect mix of adventure and relaxation. {$faker->sentence(7)}",
            "Learned so much about Cambodian culture in {$province->name}. {$faker->sentence(11)}",
            "The local cuisine in {$province->name} is incredible. {$faker->sentence(14)}"
        ];
        
        return $faker->randomElement($templates);
    }

    private function getAccommodationReviewContent(Accommodation $accommodation, $faker): string
    {
        $templates = [
            "Stayed at {$accommodation->name} for 3 nights. {$faker->sentence(12)}",
            "The staff at {$accommodation->name} were incredibly helpful. {$faker->sentence(10)}",
            "Loved the amenities at {$accommodation->name}, especially the pool. {$faker->sentence(8)}",
            "Perfect location for exploring the area. {$faker->sentence(15)}",
            "The room at {$accommodation->name} was spacious and clean. {$faker->sentence(9)}",
            "Breakfast at {$accommodation->name} was delicious with many options. {$faker->sentence(7)}",
            "Would highly recommend {$accommodation->name} to anyone visiting. {$faker->sentence(11)}",
            "The views from {$accommodation->name} are absolutely stunning. {$faker->sentence(14)}"
        ];
        
        return $faker->randomElement($templates);
    }

    private function getAttractionReviewContent(Attraction $attraction, $faker): string
    {
        $templates = [
            "Visited {$attraction->name} and it was a highlight of our trip! {$faker->sentence(10)}",
            "{$attraction->name} is a must-see when in the area. {$faker->sentence(12)}",
            "The history behind {$attraction->name} is fascinating. {$faker->sentence(8)}",
            "Well worth the entry fee. {$faker->sentence(15)}",
            "Our guide at {$attraction->name} was very knowledgeable. {$faker->sentence(9)}",
            "The views from {$attraction->name} are breathtaking. {$faker->sentence(7)}",
            "Spent several hours exploring {$attraction->name}. {$faker->sentence(11)}",
            "Perfect for families visiting with children. {$faker->sentence(14)}"
        ];
        
        return $faker->randomElement($templates);
    }
}