<?php

namespace Tests\Feature;

use App\Models\Project;
use Database\Seeders\PortfolioBatchTwoSeeder;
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
}
