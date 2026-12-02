<?php

namespace Tests\Feature;

use App\Models\Project;
use Database\Seeders\PortfolioBatchTwoSeeder;
use Database\Seeders\ProjectIndonesianSeeder;
use Database\Seeders\ProjectSpanishRussianSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioBatchTwoTest extends TestCase
{
    use RefreshDatabase;

    public function test_second_portfolio_batch_creates_indexable_project_pages(): void
    {
        $this->seed(PortfolioBatchTwoSeeder::class);

        $slugs = [
            'kost-gandamayu',
            'kost-bukit-hijau-jimbaran',
            'kos-d-mundeh',
            'kost-kedaung',
        ];

        $projects = Project::with('images')
            ->whereIn('slug', $slugs)
            ->get();

        $this->assertCount(4, $projects);

        foreach ($projects as $project) {
            $this->assertNotEmpty($project->meta_title);
            $this->assertNotEmpty($project->meta_description);
            $this->assertNotNull($project->latitude);
            $this->assertNotNull($project->longitude);
            $this->assertNotEmpty($project->image);
            $this->assertGreaterThanOrEqual(4, $project->images->count());

            $response = $this->get(route('public.projects.show', $project->slug));

            $response->assertOk();
            $response->assertSee($project->title);
            $response->assertSee('<link rel="canonical" href="'.route('public.projects.show', $project->slug).'">', false);
            $response->assertSee('<script type="application/ld+json">', false);
            $response->assertSee('"@type":"BreadcrumbList"', false);
        }

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();

        foreach ($projects as $project) {
            $sitemap->assertSee('<loc>'.route('public.projects.show', $project->slug).'</loc>', false);
        }
    }

    public function test_kost_gandamayu_renders_rental_seo_structure_and_structured_data(): void
    {
        $this->seed([
            PortfolioBatchTwoSeeder::class,
            ProjectIndonesianSeeder::class,
            ProjectSpanishRussianSeeder::class,
        ]);

        $project = Project::where('slug', 'kost-gandamayu')->firstOrFail();

        $this->assertSame('Completed', $project->status);
        $this->assertTrue((bool) $project->is_for_sale_or_rent);
        $this->assertSame('Rent', $project->property_type);
        $this->assertEquals(2000000.0, (float) $project->price);

        $enResponse = $this->get('/case-study/kost-gandamayu');
        $enResponse->assertOk();
        $enResponse->assertSee('<title>Kost Gandamayu Benoa Bali | Full-Facility Rent 2M/Month</title>', false);
        $enResponse->assertSee('Property Overview &amp; Facilities', false);
        $enResponse->assertSee('<h3 class="font-display text-lg sm:text-xl font-bold text-primary pt-2 tracking-tight">', false);
        $enResponse->assertSee('Complete Room Facilities');
        $enResponse->assertSee('<li>Air conditioning (AC) installed in every room for year-round tropical comfort</li>', false);
        $enResponse->assertSee('Rp 2.000.000');
        $enResponse->assertSee('/ month');
        $enResponse->assertSee('"@type":"RealEstateListing"', false);
        $enResponse->assertSee('"@type":"UnitPriceSpecification"', false);
        $enResponse->assertSee('"unitCode":"MON"', false);
        $enResponse->assertSee('"priceCurrency":"IDR"', false);
        $enResponse->assertDontSee('src=""', false);
        $enResponse->assertDontSee('### Complete Room Facilities', false);

        preg_match_all('/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/s', $enResponse->getContent(), $jsonLdMatches);
        $this->assertCount(5, $jsonLdMatches[1]);

        $schemas = array_map(
            fn (string $json): array => json_decode($json, true, 512, JSON_THROW_ON_ERROR),
            $jsonLdMatches[1]
        );
        $listingSchema = collect($schemas)->firstWhere('@type', 'RealEstateListing');
        $this->assertNotNull($listingSchema);
        $this->assertSame('https://schema.org', $listingSchema['@context']);
        $this->assertEquals(2000000.0, $listingSchema['offers']['price']);
        $this->assertSame('MON', $listingSchema['offers']['priceSpecification']['unitCode']);

        $idResponse = $this->get('/id/case-study/kost-gandamayu');
        $idResponse->assertOk();
        $idResponse->assertSee('<title>Kost Gandamayu Benoa Bali | Sewa Kost AC Rp 2 Jt/Bulan</title>', false);
        $idResponse->assertSee('Detail Properti &amp; Fasilitas', false);
        $idResponse->assertSee('Fasilitas Kamar Lengkap');
        $idResponse->assertSee('<li>AC di setiap kamar agar ruangan tetap sejuk dan nyaman sepanjang hari</li>', false);
        $idResponse->assertSee('Rp 2.000.000');
        $idResponse->assertSee('/ bulan');
        $idResponse->assertDontSee('src=""', false);
    }
}
