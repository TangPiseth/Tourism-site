<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccommodationSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = Province::all();

        $accommodations = [
            // Siem Reap
            [
                'name' => 'Lotus Blanc Resort',
                'province_id' => $provinces->firstWhere('name', 'Siem Reap')->id,
                'price_per_night' => 85.00,
                'rating' => 4.7,
                'amenities' => 'Free Wi-Fi, Two Swimming Pools, Spa, Temple-Inspired Architecture, Complimentary Breakfast',
                'image_path' => 'images/accommodation/lotus_blanc.jpg',
                'description' => 'Elegant resort with traditional Khmer design elements located just 10 minutes from the Angkor Archaeological Park.',
                'tips' => 'Request a room in the east wing for sunrise views and quieter surroundings.',
            ],

            // Phnom Penh
            [
                'name' => 'Sunway Urban Loft',
                'province_id' => $provinces->firstWhere('name', 'Phnom Penh')->id,
                'price_per_night' => 52.00,
                'rating' => 4.4,
                'amenities' => 'Rooftop Infinity Pool, 24-hour Fitness Center, Technology Hub, Skybar, Smartphone Room Controls',
                'image_path' => 'images/accommodation/sunway_loft.jpg',
                'description' => 'Modern, tech-forward hotel catering to business travelers and digital nomads in the heart of BKK1 district.',
                'tips' => 'Sign up for their weekly networking events to connect with local entrepreneurs.',
            ],

            // Kampot
            [
                'name' => 'Salt Fields Retreat',
                'province_id' => $provinces->firstWhere('name', 'Kampot')->id,
                'price_per_night' => 60.00,
                'rating' => 4.8,
                'amenities' => 'Farm-to-Table Restaurant, Pepper Farm Tours, River Deck, Yoga Studio, Bicycle Rental',
                'image_path' => 'images/accommodation/salt_fields.jpg',
                'description' => 'Sustainable resort overlooking traditional salt fields with panoramic views of Bokor Mountain.',
                'tips' => 'Wake up early to witness salt harvesting during dry season (December-April).',
            ],

            // Mondulkiri
            [
                'name' => 'Misty Hills Ecolodge',
                'province_id' => $provinces->firstWhere('name', 'Mondulkiri')->id,
                'price_per_night' => 40.00,
                'rating' => 4.6,
                'amenities' => 'Solar Power, Rainwater Collection, Indigenous Art Gallery, Guided Nature Walks, Community Engagement Programs',
                'image_path' => 'images/accommodation/misty_hills.jpg',
                'description' => 'Off-grid accommodation promoting environmental conservation and cultural preservation in the highlands.',
                'tips' => 'Bring warm clothes as evenings can be cool, and participate in their reforestation project for a discount.',
            ],

            // Kep
            [
                'name' => 'Mangrove Bay Cottages',
                'province_id' => $provinces->firstWhere('name', 'Kep')->id,
                'price_per_night' => 95.00,
                'rating' => 4.9,
                'amenities' => 'Private Pier, Sunset Cruises, Seafood Market Tours, Hidden Beach Access, Open-Air Movie Nights',
                'image_path' => 'images/accommodation/mangrove_bay.jpg',
                'description' => 'Secluded luxury cottages built on stilts over a protected mangrove ecosystem with direct ocean access.',
                'tips' => 'Book cottage #7 for the most privacy and best sunset views over the Gulf of Thailand.',
            ],

            // Kampong Cham
            [
                'name' => 'Mekong Terrace Inn',
                'province_id' => $provinces->firstWhere('name', 'Kampong Cham')->id,
                'price_per_night' => 22.00,
                'rating' => 4.3,
                'amenities' => 'Riverfront Dining, French Colonial Architecture, Bicycle Tours, Cultural Performances, Craft Workshops',
                'image_path' => 'images/accommodation/mekong_terrace.jpg',
                'description' => 'Charming boutique inn housed in a restored colonial building along the Mekong River promenade.',
                'tips' => 'Ask about their community-led bamboo island tours that support local livelihoods.',
            ],
        ];

        foreach ($accommodations as $accommodation) {
            \App\Models\Accommodation::create($accommodation);
        }
    }
}