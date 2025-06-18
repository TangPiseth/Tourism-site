<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create system user first
        User::firstOrCreate(
            ['email' => 'system@example.com'],
            [
                'name' => 'System Account',
                'password' => bcrypt(Str::random(64)),
                'is_admin' => true,
                'email_verified_at' => now()
            ]
        );

        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@111.com',
            'password' => bcrypt('Admin123!'),
            'is_admin' => true,
            'email_verified_at' => now()
        ]);

        // Run other seeders
        $this->call([
            ProvinceSeeder::class,
            AttractionSeeder::class,
            AccommodationSeeder::class,
            ReviewSeeder::class
        ]);
    }
}