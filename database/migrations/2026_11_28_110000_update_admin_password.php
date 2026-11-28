<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * One-off admin password reset requested by the account owner.
     * This migration is removed from the repository after it runs.
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $updated = DB::table('users')
            ->where('email', 'admin@sistemjayaabadi.com')
            ->update([
                'password' => '$2y$12$23OTjW06UVMf1rbnVx42Rus5eeA1330ZG7hk34dsnK.3T5n0w3Ume',
                'remember_token' => null,
                'updated_at' => now(),
            ]);

        echo "Admin password rows updated: {$updated}\n";
    }

    public function down(): void
    {
        // No rollback: never restore a previous admin password automatically.
    }
};
