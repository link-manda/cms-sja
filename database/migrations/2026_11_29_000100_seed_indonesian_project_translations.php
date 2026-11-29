<?php

use Database\Seeders\ProjectIndonesianSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        (new ProjectIndonesianSeeder)->run();
    }

    public function down(): void
    {
        // Indonesian translations are intentionally preserved on rollback.
    }
};
