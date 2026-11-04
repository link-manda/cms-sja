<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ensure admin user exists
        if (! User::where('email', 'admin@sja.com')->exists()) {
            User::forceCreate([
                'name' => 'Administrator',
                'email' => 'admin@sja.com',
                'password' => bcrypt('password123'),
                'email_verified_at' => now(),
            ]);
        }

        // Seed default categories
        $categories = [
            [
                'name' => 'Villa Development',
                'slug' => 'villa-development',
            ],
            [
                'name' => 'Residential Construction',
                'slug' => 'residential-construction',
            ],
            [
                'name' => 'Commercial Building',
                'slug' => 'commercial-building',
            ],
            [
                'name' => 'Infrastructure Works',
                'slug' => 'infrastructure-works',
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = Category::firstOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name']]
            );
        }

        // Seed featured projects
        $villaCategory = $categoryModels['villa-development'];

        if (! Project::where('slug', 'modern-tropical-villa')->exists()) {
            Project::create([
                'title' => 'Modern Tropical Villa',
                'slug' => 'modern-tropical-villa',
                'category_id' => $villaCategory->id,
                'location' => 'Canggu, Bali',
                'description' => 'A 3-bedroom luxury villa featuring a sunken living room, infinity pool, and sustainable bamboo architecture details.',
                'image' => 'villa_canggu.png',
                'status' => 'Completed',
                'client' => 'Private Client',
                'year' => '2024',
                'building_area' => '450 sqm',
                'land_area' => '800 sqm',
                'execution_team' => 'SJA Bali Engineering Unit',
                'meta_title' => 'Modern Tropical Villa in Canggu | Sistem Jaya Abadi',
                'meta_description' => 'A luxury 3-bedroom villa built by PT. Sistem Jaya Abadi featuring tropical design and bamboo elements in Canggu, Bali.',
            ]);
        }

        if (! Project::where('slug', 'ocean-view-cliffhouse')->exists()) {
            Project::create([
                'title' => 'Ocean View Cliffhouse',
                'slug' => 'ocean-view-cliffhouse',
                'category_id' => $villaCategory->id,
                'location' => 'Pecatu, Bali',
                'description' => 'A massive structural undertaking on the limestone cliffs of Pecatu. Engineered for extreme durability while maximizing the Indian Ocean view.',
                'image' => 'cliffhouse_pecatu.png',
                'status' => 'Ongoing',
                'client' => 'PT. Cliffside Bali Resort',
                'year' => 'In Progress',
                'building_area' => '1,200 sqm',
                'land_area' => '2,500 sqm',
                'execution_team' => 'SJA Bali Engineering Unit',
                'meta_title' => 'Ocean View Cliffhouse in Pecatu | Sistem Jaya Abadi',
                'meta_description' => 'Limestone cliff-front villa construction by PT. Sistem Jaya Abadi. Structural expertise meets high-end luxury in Pecatu, Bali.',
            ]);
        }

        $this->seedLocationAndNearbyPlaces();
    }

    /**
     * Demo coordinates and nearby facilities for the two sample projects.
     */
    private function seedLocationAndNearbyPlaces(): void
    {
        $villa = Project::where('slug', 'modern-tropical-villa')->first();

        if ($villa) {
            if ($villa->latitude === null || $villa->longitude === null) {
                $villa->update([
                    'latitude' => -8.6478000,
                    'longitude' => 115.1385000,
                ]);
            }

            if ($villa->nearbyPlaces()->count() === 0) {
                $villa->nearbyPlaces()->createMany([
                    ['category' => 'beach', 'name' => 'Batu Bolong Beach', 'distance_meters' => 1200, 'travel_time_minutes' => 5, 'sort_order' => 0],
                    ['category' => 'dining', 'name' => 'Canggu Square', 'distance_meters' => 1500, 'travel_time_minutes' => 6, 'sort_order' => 1],
                    ['category' => 'education', 'name' => 'Canggu Community School', 'distance_meters' => 900, 'travel_time_minutes' => 4, 'sort_order' => 2],
                    ['category' => 'shopping', 'name' => 'Canggu Market', 'distance_meters' => 800, 'travel_time_minutes' => 3, 'sort_order' => 3],
                    ['category' => 'healthcare', 'name' => 'BIMC Hospital Kuta', 'distance_meters' => 12000, 'travel_time_minutes' => 25, 'sort_order' => 4],
                    ['category' => 'transport', 'name' => 'Ngurah Rai International Airport', 'distance_meters' => 18000, 'travel_time_minutes' => 40, 'sort_order' => 5],
                ]);
            }
        }

        $cliffhouse = Project::where('slug', 'ocean-view-cliffhouse')->first();

        if ($cliffhouse) {
            if ($cliffhouse->latitude === null || $cliffhouse->longitude === null) {
                $cliffhouse->update([
                    'latitude' => -8.8291000,
                    'longitude' => 115.0849000,
                ]);
            }

            if ($cliffhouse->nearbyPlaces()->count() === 0) {
                $cliffhouse->nearbyPlaces()->createMany([
                    ['category' => 'beach', 'name' => 'Padang Padang Beach', 'distance_meters' => 2500, 'travel_time_minutes' => 8, 'sort_order' => 0],
                    ['category' => 'recreation', 'name' => 'Uluwatu Temple', 'distance_meters' => 4000, 'travel_time_minutes' => 12, 'sort_order' => 1],
                    ['category' => 'dining', 'name' => 'Single Fin Bali', 'distance_meters' => 3500, 'travel_time_minutes' => 10, 'sort_order' => 2],
                    ['category' => 'shopping', 'name' => 'Samasta Lifestyle Village', 'distance_meters' => 12000, 'travel_time_minutes' => 25, 'sort_order' => 3],
                    ['category' => 'healthcare', 'name' => 'BIMC Hospital Nusa Dua', 'distance_meters' => 15000, 'travel_time_minutes' => 30, 'sort_order' => 4],
                    ['category' => 'transport', 'name' => 'Ngurah Rai International Airport', 'distance_meters' => 22000, 'travel_time_minutes' => 45, 'sort_order' => 5],
                ]);
            }
        }
    }
}
