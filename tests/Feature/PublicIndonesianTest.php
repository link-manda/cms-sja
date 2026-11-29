<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicIndonesianTest extends TestCase
{
    use RefreshDatabase;

    public function test_indonesian_homepage_has_locale_urls_and_translations(): void
    {
        $response = $this->get('/id');

        $response->assertOk();
        $response->assertSee('<html lang="id"', false);
        $response->assertSee('<meta http-equiv="content-language" content="id" />', false);
        $response->assertSee('<link rel="canonical" href="'.url('/id').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="en" href="'.url('/').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="id" href="'.url('/id').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/').'">', false);
        $response->assertSee('Kontraktor Bali');
        $response->assertSee('Konsultasikan Proyek Anda');
        $response->assertSee('Tentang Kami');
        $response->assertDontSee('Consult Your Project');
    }

    public function test_english_homepage_remains_english_and_references_the_indonesian_alternate(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<html lang="en"', false);
        $response->assertSee('Bali Construction');
        $response->assertSee('Consult Your Project');
        $response->assertSee('<link rel="alternate" hreflang="id" href="'.url('/id').'">', false);
        $response->assertDontSee('Konsultasikan Proyek Anda');
    }

    public function test_sitemap_contains_indonesian_home_and_hreflang_alternates(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertSee('<loc>'.url('/id').'</loc>', false);
        $response->assertSee('hreflang="id"', false);
        $response->assertSee('hreflang="en"', false);
        $response->assertSee('hreflang="x-default"', false);
    }

    public function test_indonesian_projects_index_is_fully_localized(): void
    {
        $category = Category::factory()->create(['name' => 'Residential', 'slug' => 'residential']);
        $project = Project::factory()->create([
            'category_id' => $category->id,
            'title' => 'Tropical Villa',
            'slug' => 'tropical-villa',
            'description' => 'English description.',
            'status' => 'Ongoing',
        ]);
        $project->translations()->create([
            'locale' => 'id',
            'title' => 'Villa Tropis',
            'description' => 'Deskripsi proyek tropis.',
            'meta_title' => 'Villa Tropis | Proyek',
            'meta_description' => 'Deskripsi meta proyek tropis.',
        ]);

        $response = $this->get('/id/projects');

        $response->assertOk();
        $response->assertSee('<html lang="id"', false);
        $response->assertSee('<title>Proyek Konstruksi di Bali &amp; Indonesia | PT Sistem Jaya Abadi</title>', false);
        $response->assertSee('Portofolio Proyek');
        $response->assertSee('Filter Berdasarkan Sektor');
        $response->assertSee('Villa Tropis');
        $response->assertSee('<link rel="canonical" href="'.url('/id/projects').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="en" href="'.url('/projects').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="id" href="'.url('/id/projects').'">', false);
        $response->assertSee('hreflang="en" href="'.url('/projects').'"', false);
        $response->assertSee('hreflang="id" href="'.url('/id/projects').'"', false);
        $response->assertDontSee('Projects Portfolio');
    }

    public function test_indonesian_project_detail_uses_translated_content_and_metadata(): void
    {
        $project = Project::factory()->create([
            'title' => 'Tropical Villa',
            'slug' => 'tropical-villa',
            'description' => 'English description.',
            'status' => 'Completed',
            'execution_team' => 'SJA Engineering Team',
            'meta_title' => 'English meta title',
            'meta_description' => 'English meta description.',
        ]);
        $project->translations()->create([
            'locale' => 'id',
            'title' => 'Villa Tropis',
            'description' => 'Deskripsi proyek tropis yang lengkap.',
            'meta_title' => 'Villa Tropis | Studi Kasus',
            'meta_description' => 'Deskripsi meta proyek tropis.',
        ]);

        $response = $this->get('/id/case-study/tropical-villa');

        $response->assertOk();
        $response->assertSee('<html lang="id"', false);
        $response->assertSee('<title>Villa Tropis | Studi Kasus</title>', false);
        $response->assertSee('<meta name="description" content="Deskripsi meta proyek tropis.">', false);
        $response->assertSee('Deskripsi proyek tropis yang lengkap.');
        $response->assertSee('Kembali ke Portofolio Proyek');
        $response->assertSee('Spesifikasi Teknis Arsitektur');
        $response->assertSee('Tim Rekayasa SJA');
        $response->assertSee('<link rel="canonical" href="'.url('/id/case-study/tropical-villa').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="en" href="'.url('/case-study/tropical-villa').'">', false);
        $response->assertDontSee('English description.');
        $this->assertStringNotContainsString('__contextArgs', $response->getContent());
    }

    public function test_indonesian_project_detail_falls_back_to_english_content(): void
    {
        $project = Project::factory()->create([
            'title' => 'Fallback Villa',
            'slug' => 'fallback-villa',
            'description' => 'English fallback description.',
            'status' => 'Ongoing',
            'meta_title' => 'Fallback English Meta',
            'meta_description' => 'Fallback English meta description.',
        ]);

        $response = $this->get('/id/case-study/fallback-villa');

        $response->assertOk();
        $response->assertSee('<html lang="id"', false);
        $response->assertSee('Fallback Villa');
        $response->assertSee('English fallback description.');
        $response->assertSee('Kembali ke Portofolio Proyek');
        $response->assertSee('<title>Fallback English Meta</title>', false);
    }

    public function test_indonesian_calculator_is_localized(): void
    {
        $response = $this->get('/id/pricing-calculator');

        $response->assertOk();
        $response->assertSee('<html lang="id"', false);
        $response->assertSee('<title>Kalkulator Biaya Konstruksi Bali | PT Sistem Jaya Abadi</title>', false);
        $response->assertSee('Kalkulator Biaya Bangun');
        $response->assertSee('Estimator Visual');
        $response->assertSee('<link rel="canonical" href="'.url('/id/pricing-calculator').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="en" href="'.url('/pricing-calculator').'">', false);
        $response->assertDontSee('Construction Cost Calculator Bali | PT Sistem Jaya Abadi</title>', false);
    }

    public function test_sitemap_lists_every_page_in_all_locales(): void
    {
        $project = Project::factory()->create(['slug' => 'sitemap-project']);

        foreach (['id', 'es', 'ru'] as $locale) {
            $project->translations()->create([
                'locale' => $locale,
                'title' => 'Sitemap Project',
                'description' => 'Sitemap project translation.',
            ]);
        }

        $response = $this->get('/sitemap.xml');

        $response->assertOk();

        foreach (['', '/id', '/es', '/ru'] as $prefix) {
            foreach (['/projects', '/pricing-calculator', '/case-study/sitemap-project'] as $path) {
                $response->assertSee('<loc>'.url($prefix.$path).'</loc>', false);
            }
        }

        // Home, projects index, calculator, and one project page in four locales.
        $this->assertSame(16, substr_count($response->getContent(), '<loc>'));
    }

    public function test_indonesian_project_detail_localizes_year_map_title_alt_and_minutes(): void
    {
        $project = Project::factory()->create([
            'title' => 'Tropical Villa',
            'slug' => 'tropical-villa-localized',
            'location' => 'Benoa, Bali',
            'year' => '2025',
            'latitude' => -8.8087,
            'longitude' => 115.1999,
            'description' => 'English description.',
        ]);
        $project->translations()->create([
            'locale' => 'id',
            'title' => 'Villa Tropis Benoa',
            'description' => 'Deskripsi lengkap dalam bahasa Indonesia.',
        ]);
        $project->nearbyPlaces()->create([
            'category' => 'beach',
            'name' => 'Benoa Beach',
            'distance_meters' => 1500,
            'travel_time_minutes' => 5,
            'sort_order' => 0,
        ]);

        $response = $this->get('/id/case-study/tropical-villa-localized');

        $response->assertOk();
        $response->assertSee('Tahun 2025');
        $response->assertDontSee('Year 2025');
        $response->assertSee('alt="Villa Tropis Benoa di Benoa, Bali"', false);
        $response->assertSee('data-title="Villa Tropis Benoa"', false);
        $response->assertSee('5 mnt');
    }
}
