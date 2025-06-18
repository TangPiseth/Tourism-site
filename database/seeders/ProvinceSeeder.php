<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run()
    {
        $provinces = [
            [
                'name' => 'Preah Sihanouk',
                'description' => 'Cambodia\'s premier beach destination with tropical islands, seaside resorts, and a bustling port city.',
                'image_path' => 'images/provinces/preah_sihanouk.jpg',
                'slug' => 'preah-sihanouk',
                'highlights' => 'Sokha Beach, Koh Rong Island, Ream National Park, Independence Beach',
                'climate_change_impact' => 'Coastal erosion and coral reef damage from rising sea temperatures.',
                'visitor_rating' => 4.2,
                'weather' => 'Tropical with year-round warm temperatures and heavy rainfall from May to October.',
                'travel_tips' => 'Book accommodations on islands in advance and be prepared for power outages.',
                'transportation_options' => 'Tuk-tuks, motorcycle taxis, and boat services to islands.',
                'local_cuisine' => 'Fresh seafood barbecue, crab with Kampot pepper, coconut curries.',
                'cultural_events' => 'Sea Festival (December), Chinese New Year celebrations.',
                'safety_tips' => 'Be careful swimming during monsoon season and secure valuables on beaches.',
                'emergency_numbers' => 'Police: 117, Ambulance: 119, Fire: 118',
                'local_language' => 'Khmer',
                'population' => 235000,
            ],
            [
                'name' => 'Kratie',
                'description' => 'A charming riverside province famous for its endangered Irrawaddy dolphins and French colonial architecture.',
                'image_path' => 'images/provinces/kratie.jpg',
                'slug' => 'kratie',
                'highlights' => 'Irrawaddy Dolphin Viewing, Koh Trong Island, Mekong River Sunset, 100-Pillar Pagoda',
                'climate_change_impact' => 'Changing Mekong water levels threatening dolphin habitats and riverbank communities.',
                'visitor_rating' => 4.5,
                'weather' => 'Hot and humid with pronounced wet and dry seasons.',
                'travel_tips' => 'Visit early morning for best dolphin spotting opportunities.',
                'transportation_options' => 'Bicycle rentals, tuk-tuks, and riverboat services.',
                'local_cuisine' => 'Mekong river fish amok, sticky rice in bamboo, and wild honey products.',
                'cultural_events' => 'Dolphin Conservation Day, Pchum Ben ceremonies.',
                'safety_tips' => 'Observe water safety rules during river activities.',
                'emergency_numbers' => 'Police: 117, Ambulance: 119, Fire: 118',
                'local_language' => 'Khmer',
                'population' => 330000,
            ],
            [
                'name' => 'Preah Vihear',
                'description' => 'Remote northern province home to a spectacular UNESCO-listed temple perched on a cliff edge overlooking Thailand.',
                'image_path' => 'images/provinces/preah_vihear.jpg',
                'slug' => 'preah-vihear',
                'highlights' => 'Preah Vihear Temple, Koh Ker Temple Complex, Beng Mealea, Remote Villages',
                'climate_change_impact' => 'Drought affecting ancient water management systems and increasing forest fires.',
                'visitor_rating' => 4.7,
                'weather' => 'Hot with cooler evenings on higher elevations; dramatic monsoon season.',
                'travel_tips' => 'Hire a local guide and bring cash as ATMs are scarce.',
                'transportation_options' => '4x4 vehicles and motorcycle taxis for temple access.',
                'local_cuisine' => 'Wild jungle herbs, bamboo shoot soup, and traditional Khmer meals.',
                'cultural_events' => 'Temple anniversary celebrations, indigenous harvest festivals.',
                'safety_tips' => 'Stay on marked paths due to historical landmine presence in remote areas.',
                'emergency_numbers' => 'Police: 117, Ambulance: 119, Fire: 118',
                'local_language' => 'Khmer',
                'population' => 235000,
            ],
            [
                'name' => 'Kampong Thom',
                'description' => 'Central province featuring pre-Angkorian temple complexes and traditional silk weaving villages.',
                'image_path' => 'images/provinces/kampong_thom.jpg',
                'slug' => 'kampong-thom',
                'highlights' => 'Sambor Prei Kuk, Santuk Silk Farm, Phnom Santuk Mountain, Stung Sen River',
                'climate_change_impact' => 'Irregular rainfall patterns affecting ancient reservoir systems and agriculture.',
                'visitor_rating' => 4.3,
                'weather' => 'Hot with high humidity; cooler from November to February.',
                'travel_tips' => 'Combine with trips to Siem Reap or Kampong Cham for a cultural circuit.',
                'transportation_options' => 'Shared taxis, motorbike rentals, and long-distance buses.',
                'local_cuisine' => 'Grilled fish with green mango salad, lotus seed specialties, and palm sugar treats.',
                'cultural_events' => 'Silk weaving demonstrations, traditional wedding ceremonies.',
                'safety_tips' => 'Bring mosquito repellent and adequate water for temple explorations.',
                'emergency_numbers' => 'Police: 117, Ambulance: 119, Fire: 118',
                'local_language' => 'Khmer',
                'population' => 750000,
            ],
            [
                'name' => 'Banteay Meanchey',
                'description' => 'Border province with Thailand known for historical sites, border markets, and rural landscapes.',
                'image_path' => 'images/provinces/banteay_meanchey.jpg',
                'slug' => 'banteay-meanchey',
                'highlights' => 'Banteay Chhmar Temple, Malai Border Market, O\'Chrou District, Sisophon Town',
                'climate_change_impact' => 'Severe drought alternating with flash flooding affecting border communities.',
                'visitor_rating' => 4.0,
                'weather' => 'Hot and dry with seasonal monsoon rains.',
                'travel_tips' => 'Prepare proper documentation for cross-border travel and visits to remote sites.',
                'transportation_options' => 'Shared taxis, motorcycle rentals, and international bus services.',
                'local_cuisine' => 'Thai-influenced dishes, noodle soups, and border market specialties.',
                'cultural_events' => 'Cross-border festivals, Thai-Khmer cultural exchanges.',
                'safety_tips' => 'Respect border protocols and be cautious in remote temple areas.',
                'emergency_numbers' => 'Police: 117, Ambulance: 119, Fire: 118',
                'local_language' => 'Khmer',
                'population' => 860000,
            ],
            [
                'name' => 'Takeo',
                'description' => 'Known as the "cradle of Cambodian civilization" with ancient temples, archaeological sites, and traditional pottery villages.',
                'image_path' => 'images/provinces/takeo.jpg',
                'slug' => 'takeo',
                'highlights' => 'Phnom Da, Angkor Borei Museum, Ta Prohm Tonle Bati, Takeo Silk Villages',
                'climate_change_impact' => 'Changing water levels in ancient canal systems and archaeological sites.',
                'visitor_rating' => 4.4,
                'weather' => 'Hot year-round with distinctive wet and dry seasons.',
                'travel_tips' => 'Visit during dry season for better access to archaeological sites.',
                'transportation_options' => 'Speedboats to Angkor Borei, tuk-tuks, and shared taxis.',
                'local_cuisine' => 'Traditional Khmer soups, freshwater fish dishes, and unique rice cakes.',
                'cultural_events' => 'Pottery festivals, archaeological exhibitions, ancestral ceremonies.',
                'safety_tips' => 'Bring sun protection and plenty of water for archaeological explorations.',
                'emergency_numbers' => 'Police: 117, Ambulance: 119, Fire: 118',
                'local_language' => 'Khmer',
                'population' => 925000,
            ],
        ];

        foreach ($provinces as $province) {
            \App\Models\Province::firstOrCreate(
                ['slug' => $province['slug']], // Check uniqueness by slug
                $province
            );
        }
    }
}