<?php

namespace Tests\Feature;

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
        $response->assertSee('<link rel="canonical" href="'.url('/id').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="en" href="'.url('/').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="id" href="'.url('/id').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/').'">', false);
        $response->assertSee('Konstruksi Bali');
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
}
