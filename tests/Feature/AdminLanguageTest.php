<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_render_in_english(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();

        $pages = [
            route('dashboard'),
            route('projects.index'),
            route('projects.create'),
            route('projects.edit', $project),
            route('categories.index'),
            route('settings.index'),
            route('profile.edit'),
            route('backups.index'),
            route('calculator.index'),
            route('projects.archive'),
        ];

        $indonesian = [
            'Gunakan angka',
            'Luas Bangunan',
            'Luas Tanah',
            'Informasi Tipe',
            'Untuk properti',
            'Buka Tools',
            'Memuat sistem',
            'Unggahan Terlalu Besar',
            'Kembali ke Form',
            'Nama berkas video',
            'Ukuran berkas video',
            'Tipe format video',
            'Boarding/Kos',
        ];

        foreach ($pages as $url) {
            $response = $this->actingAs($user)->get($url);

            $response->assertOk();

            foreach ($indonesian as $text) {
                $response->assertDontSee($text, false);
            }
        }
    }
}
