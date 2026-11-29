<?php

use Database\Seeders\PortfolioBatchThreeSeeder;
use Database\Seeders\PortfolioBatchTwoSeeder;
use Database\Seeders\PortfolioSeeder;
use Database\Seeders\ProjectIndonesianSeeder;
use Database\Seeders\ProjectSpanishRussianSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Refresh SEO copy and multi-language translations without touching
     * dashboard-managed coordinates, media, status, or pricing fields.
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        (new PortfolioSeeder)->run(copyOnly: true);
        (new PortfolioBatchTwoSeeder)->run(copyOnly: true);
        (new PortfolioBatchThreeSeeder)->run(copyOnly: true);
        (new ProjectIndonesianSeeder)->run();
        (new ProjectSpanishRussianSeeder)->run();
    }

    public function down(): void
    {
        // Refreshed portfolio copy is intentionally preserved on rollback.
    }
};
