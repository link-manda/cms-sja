<?php

use Database\Seeders\PortfolioBatchThreeSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Add the guest-house and homestay entries on deploy.
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        (new PortfolioBatchThreeSeeder)->run();
    }

    public function down(): void
    {
        // Portfolio content is intentionally preserved on rollback.
    }
};
