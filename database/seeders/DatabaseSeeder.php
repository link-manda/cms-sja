<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Local development admin. Production accounts are managed separately.
        if (! User::where('email', 'admin@sja.com')->exists()) {
            User::forceCreate([
                'name' => 'Administrator',
                'email' => 'admin@sja.com',
                'password' => bcrypt('password123'),
                'email_verified_at' => now(),
            ]);
        }

        $this->call([
            PortfolioSeeder::class,
            PortfolioBatchTwoSeeder::class,
            PortfolioBatchThreeSeeder::class,
            ProjectIndonesianSeeder::class,
            ProjectSpanishRussianSeeder::class,
        ]);
    }
}
