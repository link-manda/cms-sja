<?php

use Database\Seeders\PortfolioSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Create the first three portfolio entries without requiring shell access
     * on the production host. The seeder is idempotent, so it is safe to run
     * again from `php artisan db:seed --class=PortfolioSeeder`.
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        (new PortfolioSeeder)->run();
    }

    public function down(): void
    {
        // Portfolio content is intentionally preserved on rollback.
    }
};
