<?php

use Database\Seeders\ProjectSpanishRussianSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        (new ProjectSpanishRussianSeeder)->run();
    }

    public function down(): void
    {
        // Spanish and Russian translations are intentionally preserved on rollback.
    }
};
