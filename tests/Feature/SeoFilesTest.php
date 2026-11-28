<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoFilesTest extends TestCase
{
    use RefreshDatabase;

    public function test_robots_txt_points_to_the_public_sitemap_and_blocks_admin_paths(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('Disallow: /manage/', false);
        $response->assertSee('Disallow: /login', false);
        $response->assertSee('Sitemap: '.route('sitemap'), false);
        $response->assertDontSee('sistemjayaabadi.biz.id');
    }

    public function test_sitemap_contains_public_pages_and_project_details(): void
    {
        $project = Project::factory()->create([
            'slug' => 'sitemap-test-project',
            'title' => 'Sitemap Test Project',
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false);

        $xml = simplexml_load_string($response->getContent());

        $this->assertNotFalse($xml);
        $this->assertSame('urlset', $xml->getName());

        $response->assertSee('<loc>'.url('/').'</loc>', false);
        $response->assertSee('<loc>'.route('public.projects.index').'</loc>', false);
        $response->assertSee('<loc>'.route('public.calculator.index').'</loc>', false);
        $response->assertSee('<loc>'.route('public.projects.show', $project->slug).'</loc>', false);
        $response->assertDontSee('sistemjayaabadi.biz.id');
    }
}
