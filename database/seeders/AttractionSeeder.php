<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttractionSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = Province::all();

        $attractions = [
            // Siem Reap
            [
                'name' => 'Banteay Srei Temple',
                'province_id' => $provinces->firstWhere('name', 'Siem Reap')->id,
                'type' => 'Historical Site',
                'description' => 'Known as the "Citadel of Women," this 10th-century temple is renowned for its intricate pink sandstone carvings and exceptional state of preservation.',
                'entry_fee' => 37.00,
                'opening_hours' => '7:30 AM - 5:30 PM',
                'image_path' => 'images/attractions/banteay_srei.jpg',
                'visitor_rating' => 4.8,
                'tips' => 'Visit in the early morning when the pink sandstone glows in the morning light. Located about 25km from the main Angkor complex.',
            ],

            // Phnom Penh
            [
                'name' => 'Sisowath Quay',
                'province_id' => $provinces->firstWhere('name', 'Phnom Penh')->id,
                'type' => 'Urban Promenade',
                'description' => 'A lively 3km promenade along the Tonle Sap River featuring restaurants, cafes, and vibrant night markets with stunning views of the river confluence.',
                'entry_fee' => 0.00,
                'opening_hours' => '24/7',
                'image_path' => 'images/attractions/sisowath_quay.jpg',
                'visitor_rating' => 4.5,
                'tips' => 'Most beautiful at sunset when locals gather for exercise and street food. Perfect for an evening stroll after visiting nearby Royal Palace.',
            ],

            // Kampong Cham
            [
                'name' => 'Koh Pen Bamboo Bridge',
                'province_id' => $provinces->firstWhere('name', 'Kampong Cham')->id,
                'type' => 'Cultural Landmark',
                'description' => 'Cambodia\'s longest bamboo bridge, rebuilt annually after each rainy season, connecting the mainland to Koh Pen island across the Mekong River.',
                'entry_fee' => 1.00,
                'opening_hours' => '6:00 AM - 6:00 PM',
                'image_path' => 'images/attractions/koh_pen_bridge.jpg',
                'visitor_rating' => 4.6,
                'tips' => 'Cross the bridge during dry season (Nov-May) and rent a bicycle to explore Koh Pen island\'s rural landscapes and villages.',
            ],

            // Tbong Khmum
            [
                'name' => 'Phnom Da Resort',
                'province_id' => $provinces->firstWhere('name', 'Tboung Khmum')->id,
                'type' => 'Natural & Historical',
                'description' => 'A picturesque hill with ancient temple ruins, caves, and breathtaking views of the surrounding countryside and rubber plantations.',
                'entry_fee' => 2.00,
                'opening_hours' => '7:00 AM - 5:00 PM',
                'image_path' => 'images/attractions/phnom_da.jpg',
                'visitor_rating' => 4.3,
                'tips' => 'Bring water and snacks as facilities are limited. The climb is moderate but rewarding for panoramic views.',
            ],

            // Kep
            [
                'name' => 'Kep Butterfly Garden',
                'province_id' => $provinces->firstWhere('name', 'Kep')->id,
                'type' => 'Eco-Tourism',
                'description' => 'A tranquil sanctuary featuring hundreds of colorful butterfly species native to Cambodia, set within lush tropical gardens.',
                'entry_fee' => 3.00,
                'opening_hours' => '8:00 AM - 5:00 PM',
                'image_path' => 'images/attractions/kep_butterfly.jpg',
                'visitor_rating' => 4.4,
                'tips' => 'Visit mid-morning when butterflies are most active. Educational tours available that support local conservation efforts.',
            ],

            // Kampot
            [
                'name' => 'La Plantation Pepper Farm',
                'province_id' => $provinces->firstWhere('name', 'Kampot')->id,
                'type' => 'Agricultural Tour',
                'description' => 'Organic pepper farm offering insightful tours of Cambodia\'s famous Kampot pepper production with tastings and cooking demonstrations.',
                'entry_fee' => 0.00,
                'opening_hours' => '9:00 AM - 6:00 PM',
                'image_path' => 'images/attractions/la_plantation.jpg',
                'visitor_rating' => 4.7,
                'tips' => 'Free guided tours available in multiple languages. Try their pepper-infused dishes at the on-site restaurant with stunning countryside views.',
            ],
        ];

        foreach ($attractions as $attraction) {
            \App\Models\Attraction::create($attraction);
        }
    }
}