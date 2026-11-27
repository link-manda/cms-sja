<?php

namespace Tests\Feature;

use App\Models\Project;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_seeder_creates_indexable_project_pages(): void
    {
        $this->seed(PortfolioSeeder::class);

        $projects = Project::with('images')
            ->whereIn('slug', [
                'kost-perintis-utama',
                'kost-cendrawasih',
                'karang-graha-homestay',
            ])
            ->get();

        $this->assertCount(3, $projects);

        foreach ($projects as $project) {
            $this->assertNotEmpty($project->meta_title);
            $this->assertNotEmpty($project->meta_description);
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
}
