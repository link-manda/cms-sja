<?php

namespace Tests\Feature;

use App\Models\Project;
use Database\Seeders\PortfolioBatchThreeSeeder;
use Database\Seeders\PortfolioBatchTwoSeeder;
use Database\Seeders\PortfolioSeeder;
use Database\Seeders\ProjectIndonesianSeeder;
use Database\Seeders\ProjectSpanishRussianSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSpanishRussianTest extends TestCase
{
    use RefreshDatabase;

    public function test_spanish_homepage_is_localized_with_all_alternates(): void
    {
        $response = $this->get('/es');

        $response->assertOk();
        $response->assertSee('<html lang="es"', false);
        $response->assertSee('<title>Empresa de construcción en Bali | PT Sistem Jaya Abadi</title>', false);
        $response->assertSee('Construcción en Bali');
        $response->assertSee('<link rel="canonical" href="'.url('/es').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="en" href="'.url('/').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="id" href="'.url('/id').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="es" href="'.url('/es').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="ru" href="'.url('/ru').'">', false);
        $response->assertSee('<meta property="og:locale" content="es_ES">', false);
        $response->assertSee('<meta property="og:locale:alternate" content="ru_RU">', false);
    }

    public function test_russian_homepage_is_localized_with_all_alternates(): void
    {
        $response = $this->get('/ru');

        $response->assertOk();
        $response->assertSee('<html lang="ru"', false);
        $response->assertSee('<title>Строительная компания на Бали | PT Sistem Jaya Abadi</title>', false);
        $response->assertSee('Строительство на Бали');
        $response->assertSee('<link rel="canonical" href="'.url('/ru').'">', false);
        $response->assertSee('<meta property="og:locale" content="ru_RU">', false);
        $response->assertSee('<meta property="og:locale:alternate" content="es_ES">', false);
    }

    public function test_spanish_projects_index_uses_translated_content(): void
    {
        $project = Project::factory()->create([
            'title' => 'Tropical Villa',
            'slug' => 'tropical-villa',
            'description' => 'English description.',
        ]);
        $project->translations()->create([
            'locale' => 'es',
            'title' => 'Villa Tropical',
            'description' => 'Descripción del proyecto tropical.',
        ]);

        $response = $this->get('/es/projects');

        $response->assertOk();
        $response->assertSee('<html lang="es"', false);
        $response->assertSee('Proyectos de construcción en Bali e Indonesia');
        $response->assertSee('Portafolio de proyectos');
        $response->assertSee('Villa Tropical');
        $response->assertSee('<link rel="canonical" href="'.url('/es/projects').'">', false);
    }

    public function test_russian_projects_index_uses_translated_content(): void
    {
        $project = Project::factory()->create([
            'title' => 'Tropical Villa',
            'slug' => 'tropical-villa',
            'description' => 'English description.',
        ]);
        $project->translations()->create([
            'locale' => 'ru',
            'title' => 'Тропическая вилла',
            'description' => 'Описание тропического проекта.',
        ]);

        $response = $this->get('/ru/projects');

        $response->assertOk();
        $response->assertSee('<html lang="ru"', false);
        $response->assertSee('Строительные проекты на Бали и в Индонезии');
        $response->assertSee('Тропическая вилла');
        $response->assertSee('<link rel="canonical" href="'.url('/ru/projects').'">', false);
    }

    public function test_spanish_project_detail_uses_translated_metadata(): void
    {
        $project = Project::factory()->create([
            'title' => 'Tropical Villa',
            'slug' => 'tropical-villa',
            'description' => 'English description.',
            'meta_title' => 'English meta title',
            'meta_description' => 'English meta description.',
        ]);
        $project->translations()->create([
            'locale' => 'es',
            'title' => 'Villa Tropical',
            'description' => 'Descripción del proyecto tropical.',
            'meta_title' => 'Villa Tropical | Caso de estudio',
            'meta_description' => 'Descripción meta del proyecto tropical.',
        ]);

        $response = $this->get('/es/case-study/tropical-villa');

        $response->assertOk();
        $response->assertSee('<html lang="es"', false);
        $response->assertSee('<title>Villa Tropical | Caso de estudio</title>', false);
        $response->assertSee('<meta name="description" content="Descripción meta del proyecto tropical.">', false);
        $response->assertSee('Descripción del proyecto tropical.');
        $response->assertSee('Volver al portafolio de proyectos');
        $response->assertSee('<link rel="canonical" href="'.url('/es/case-study/tropical-villa').'">', false);
        $this->assertStringNotContainsString('__contextArgs', $response->getContent());
    }

    public function test_russian_project_detail_uses_translated_metadata(): void
    {
        $project = Project::factory()->create([
            'title' => 'Tropical Villa',
            'slug' => 'tropical-villa',
            'description' => 'English description.',
            'meta_title' => 'English meta title',
            'meta_description' => 'English meta description.',
        ]);
        $project->translations()->create([
            'locale' => 'ru',
            'title' => 'Тропическая вилла',
            'description' => 'Описание тропического проекта.',
            'meta_title' => 'Тропическая вилла | Кейс',
            'meta_description' => 'Мета-описание тропического проекта.',
        ]);

        $response = $this->get('/ru/case-study/tropical-villa');

        $response->assertOk();
        $response->assertSee('<html lang="ru"', false);
        $response->assertSee('<title>Тропическая вилла | Кейс</title>', false);
        $response->assertSee('<meta name="description" content="Мета-описание тропического проекта.">', false);
        $response->assertSee('Описание тропического проекта.');
        $response->assertSee('Назад к портфолио');
        $response->assertSee('<link rel="canonical" href="'.url('/ru/case-study/tropical-villa').'">', false);
    }

    public function test_spanish_and_russian_calculators_are_localized(): void
    {
        $spanish = $this->get('/es/pricing-calculator');
        $spanish->assertOk();
        $spanish->assertSee('<html lang="es"', false);
        $spanish->assertSee('Calculadora de costes de construcción en Bali');
        $spanish->assertSee('Estimador Visual');

        $russian = $this->get('/ru/pricing-calculator');
        $russian->assertOk();
        $russian->assertSee('<html lang="ru"', false);
        $russian->assertSee('Калькулятор стоимости строительства на Бали');
        $russian->assertSee('визуальный расчёт');
    }

    public function test_language_selector_links_to_all_locales(): void
    {
        $response = $this->get('/id/projects');

        $response->assertOk();
        $response->assertSee('hreflang="en" href="'.url('/projects').'"', false);
        $response->assertSee('hreflang="id" href="'.url('/id/projects').'"', false);
        $response->assertSee('hreflang="es" href="'.url('/es/projects').'"', false);
        $response->assertSee('hreflang="ru" href="'.url('/ru/projects').'"', false);
    }

    public function test_spanish_and_russian_pagination_are_localized(): void
    {
        Project::factory()->count(10)->create();

        $spanish = $this->get('/es/projects');
        $spanish->assertOk();
        $spanish->assertSee('10 proyectos en portafolio');
        $spanish->assertSee('Mostrando');
        $spanish->assertSee('resultados');

        $russian = $this->get('/ru/projects');
        $russian->assertOk();
        $russian->assertSee('10 проектов в портфолио');
        $russian->assertSee('Показано');
        $russian->assertSee('результатов');
    }

    public function test_untranslated_project_falls_back_with_noindex_and_no_false_hreflang(): void
    {
        $project = Project::factory()->create([
            'title' => 'Fallback Villa',
            'slug' => 'fallback-villa',
            'description' => 'English fallback description.',
        ]);

        $response = $this->get('/es/case-study/fallback-villa');

        $response->assertOk();
        $response->assertSee('Fallback Villa');
        $response->assertSee('English fallback description.');
        $response->assertSee('<meta name="robots" content="noindex, follow">', false);
        $response->assertSee('<link rel="alternate" hreflang="en" href="'.url('/case-study/fallback-villa').'">', false);
        $response->assertDontSee('<link rel="alternate" hreflang="es" href="'.url('/es/case-study/fallback-villa').'">', false);
    }

    public function test_russian_pluralization_handles_zero_and_compound_numbers(): void
    {
        app()->setLocale('ru');

        $this->assertSame('0 проектов в портфолио', trans_choice('public.projects_index.portfolio_count', 0, ['count' => 0]));
        $this->assertSame('1 проект в портфолио', trans_choice('public.projects_index.portfolio_count', 1, ['count' => 1]));
        $this->assertSame('2 проекта в портфолио', trans_choice('public.projects_index.portfolio_count', 2, ['count' => 2]));
        $this->assertSame('21 проект в портфолио', trans_choice('public.projects_index.portfolio_count', 21, ['count' => 21]));
        $this->assertSame('22 проекта в портфолио', trans_choice('public.projects_index.portfolio_count', 22, ['count' => 22]));
        $this->assertSame('21 место', trans_choice('public.nearby.places', 21, ['count' => 21]));
    }

    public function test_portfolio_seo_copy_refresh_keeps_metadata_in_bounds_and_preserves_coordinates(): void
    {
        $this->seed([
            PortfolioSeeder::class,
            PortfolioBatchTwoSeeder::class,
            PortfolioBatchThreeSeeder::class,
            ProjectIndonesianSeeder::class,
            ProjectSpanishRussianSeeder::class,
        ]);

        // Simulate a dashboard coordinate edit before running copy-only refresh.
        Project::where('slug', 'kost-perintis-utama')->update(['latitude' => -8.7000000, 'longitude' => 115.2000000]);
        (new PortfolioSeeder)->run(copyOnly: true);

        $edited = Project::where('slug', 'kost-perintis-utama')->firstOrFail();
        $this->assertEqualsWithDelta(-8.7, $edited->latitude, 0.0001);
        $this->assertEqualsWithDelta(115.2, $edited->longitude, 0.0001);

        $projects = Project::with('translations')->get();
        $this->assertCount(9, $projects);

        foreach ($projects as $project) {
            $this->assertLessThanOrEqual(60, mb_strlen((string) $project->meta_title), "EN meta_title too long for {$project->slug}");
            $this->assertLessThanOrEqual(160, mb_strlen((string) $project->meta_description), "EN meta_description too long for {$project->slug}");

            foreach (['id', 'es', 'ru'] as $locale) {
                $translation = $project->translation($locale);
                $this->assertNotNull($translation, "Missing {$locale} translation for {$project->slug}");
                $this->assertLessThanOrEqual(60, mb_strlen((string) $translation->meta_title), "{$locale} meta_title too long for {$project->slug}");
                $this->assertLessThanOrEqual(160, mb_strlen((string) $translation->meta_description), "{$locale} meta_description too long for {$project->slug}");
            }
        }
    }
}
