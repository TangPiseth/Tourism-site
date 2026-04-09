<?php

namespace Database\Seeders;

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

        // Create admin user with secure, configurable credentials.
        $adminEmail = env('SEED_ADMIN_EMAIL', 'admin@example.com');
        $plainAdminPassword = env('SEED_ADMIN_PASSWORD', Str::random(20));

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Admin',
                'password' => bcrypt($plainAdminPassword),
                'is_admin' => true,
                'email_verified_at' => now()
            ]
        );

        if ($this->command) {
            $this->command->warn('Seeded admin credentials (store safely):');
            $this->command->line("  Email: {$adminEmail}");
            $this->command->line("  Password: {$plainAdminPassword}");
        }

        // Run other seeders
        $this->call([
            ProvinceSeeder::class,
            AttractionSeeder::class,
            AccommodationSeeder::class,
            ReviewSeeder::class
        ]);
    }
}
