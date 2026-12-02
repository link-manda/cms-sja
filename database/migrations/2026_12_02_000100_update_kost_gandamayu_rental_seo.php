<?php

use App\Models\Project;
use Database\Seeders\PortfolioBatchTwoSeeder;
use Database\Seeders\ProjectIndonesianSeeder;
use Database\Seeders\ProjectSpanishRussianSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Align Kost Gandamayu with its monthly rental listing (Rp 2.000.000/month),
     * complete room facilities (AC and essential furnishings), Completed status,
     * and rental-focused SEO metadata across all supported locales.
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $project = Project::where('slug', 'kost-gandamayu')->first();

        if (! $project) {
            return;
        }

        (new PortfolioBatchTwoSeeder)->run(copyOnly: true, onlySlug: 'kost-gandamayu');

        $project->update([
            'status' => 'Completed',
            'is_for_sale_or_rent' => true,
            'property_type' => 'Rent',
            'price' => 2000000,
        ]);

        $project->images()
            ->where('image_path', 'projects/kost-gandamayu/facade.webp')
            ->update([
                'alt_text' => 'Front facade of Kost Gandamayu two-storey boarding house in Benoa, Bali',
            ]);

        (new ProjectIndonesianSeeder)->run(onlySlug: 'kost-gandamayu');
        (new ProjectSpanishRussianSeeder)->run(onlySlug: 'kost-gandamayu');
    }

    public function down(): void
    {
        // Rental listing SEO copy is intentionally preserved on rollback.
    }
};
