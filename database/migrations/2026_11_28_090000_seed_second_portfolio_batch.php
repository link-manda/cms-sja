<?php

use Database\Seeders\PortfolioBatchTwoSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Add the second batch of portfolio projects on deploy.
     *
     * Kept separate from the first batch so later dashboard edits, such as
     * coordinates on existing projects, are not overwritten.
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        (new PortfolioBatchTwoSeeder)->run();
    }

    public function down(): void
    {
        // Portfolio content is intentionally preserved on rollback.
    }
};
