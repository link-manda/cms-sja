<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectNearbyPlace;
use App\Models\User;
use App\Support\MapTiles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectNearbyTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->user = User::factory()->create();
    }

    public function test_project_can_be_stored_with_coordinates_and_nearby_places(): void
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->user)->post(route('projects.store'), [
            'title' => 'Canggu Residence',
            'slug' => 'canggu-residence',
            'category_id' => $category->id,
            'location' => 'Canggu, Bali',
            'latitude' => -8.6478,
            'longitude' => 115.1385,
            'description' => 'A residence close to the beach.',
            'image' => UploadedFile::fake()->image('canggu.jpg'),
            'status' => 'Ongoing',
            'nearby_places_present' => '1',
            'nearby_places' => [
                [
                    'category' => 'beach',
                    'name' => 'Batu Bolong Beach',
                    'distance_meters' => 1200,
                    'travel_time_minutes' => 5,
                ],
                [
                    'category' => 'transport',
                    'name' => 'Ngurah Rai International Airport',
                    'distance_meters' => 18000,
                    'travel_time_minutes' => 40,
                ],
            ],
        ]);

        $response->assertRedirect(route('projects.index'));

        $project = Project::firstOrFail();

        $this->assertEqualsWithDelta(-8.6478, $project->latitude, 0.0000001);
        $this->assertEqualsWithDelta(115.1385, $project->longitude, 0.0000001);

        $this->assertDatabaseHas('project_nearby_places', [
            'project_id' => $project->id,
            'category' => 'beach',
            'name' => 'Batu Bolong Beach',
            'distance_meters' => 1200,
            'travel_time_minutes' => 5,
            'sort_order' => 0,
        ]);

        $this->assertDatabaseHas('project_nearby_places', [
            'project_id' => $project->id,
            'category' => 'transport',
            'name' => 'Ngurah Rai International Airport',
            'sort_order' => 1,
        ]);
    }

    public function test_updating_a_project_replaces_nearby_places_in_order(): void
    {
        $project = Project::factory()->create();
        $project->nearbyPlaces()->createMany([
            ['category' => 'beach', 'name' => 'Old Beach', 'sort_order' => 0],
            ['category' => 'other', 'name' => 'Old Place', 'sort_order' => 1],
        ]);

        $category = Category::factory()->create();

        $response = $this->actingAs($this->user)->put(route('projects.update', $project->id), [
            'title' => 'Updated Residence',
            'slug' => 'updated-residence',
            'category_id' => $category->id,
            'location' => 'Canggu, Bali',
            'description' => 'Updated description.',
            'status' => 'Ongoing',
            'nearby_places_present' => '1',
            'nearby_places' => [
                [
                    'category' => 'education',
                    'name' => 'Canggu Community School',
                    'distance_meters' => 900,
                    'travel_time_minutes' => 4,
                ],
            ],
        ]);

        $response->assertRedirect(route('projects.index'));

        $this->assertDatabaseMissing('project_nearby_places', ['name' => 'Old Beach']);
        $this->assertDatabaseMissing('project_nearby_places', ['name' => 'Old Place']);
        $this->assertDatabaseHas('project_nearby_places', [
            'project_id' => $project->id,
            'name' => 'Canggu Community School',
            'sort_order' => 0,
        ]);
    }

    public function test_removing_all_nearby_rows_clears_the_relation(): void
    {
        $project = Project::factory()->create();
        $project->nearbyPlaces()->create([
            'category' => 'beach',
            'name' => 'Old Beach',
            'sort_order' => 0,
        ]);

        $category = Category::factory()->create();

        $this->actingAs($this->user)->put(route('projects.update', $project->id), [
            'title' => 'Updated Residence',
            'slug' => 'updated-residence',
            'category_id' => $category->id,
            'location' => 'Canggu, Bali',
            'description' => 'Updated description.',
            'status' => 'Ongoing',
            'nearby_places_present' => '1',
        ])->assertRedirect(route('projects.index'));

        $this->assertSame(0, ProjectNearbyPlace::where('project_id', $project->id)->count());
    }

    public function test_coordinates_must_be_provided_together_and_within_range(): void
    {
        $category = Category::factory()->create();

        $payload = [
            'title' => 'Invalid Coordinates',
            'slug' => 'invalid-coordinates',
            'category_id' => $category->id,
            'location' => 'Bali',
            'description' => 'Invalid coordinates.',
            'image' => UploadedFile::fake()->image('invalid.jpg'),
            'status' => 'Ongoing',
            'latitude' => -8.6478,
        ];

        $this->actingAs($this->user)
            ->post(route('projects.store'), $payload)
            ->assertSessionHasErrors('longitude');

        $payload['longitude'] = 200;

        $this->actingAs($this->user)
            ->post(route('projects.store'), $payload)
            ->assertSessionHasErrors('longitude');
    }

    public function test_nearby_category_must_be_known(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->user)->post(route('projects.store'), [
            'title' => 'Invalid Nearby Category',
            'slug' => 'invalid-nearby-category',
            'category_id' => $category->id,
            'location' => 'Bali',
            'description' => 'Invalid nearby category.',
            'image' => UploadedFile::fake()->image('invalid-category.jpg'),
            'status' => 'Ongoing',
            'nearby_places_present' => '1',
            'nearby_places' => [
                ['category' => 'unknown-category', 'name' => 'Mystery Place'],
            ],
        ])->assertSessionHasErrors('nearby_places.0.category');
    }

    public function test_map_tiles_fall_back_to_openstreetmap_without_a_carto_key(): void
    {
        config()->set('services.carto.key', null);

        $this->assertSame('osm', MapTiles::provider());
        $this->assertSame('https://tile.openstreetmap.org/{z}/{x}/{y}.png', MapTiles::rasterUrl());
        $this->assertStringContainsString('OpenStreetMap', MapTiles::attribution());
        $this->assertSame(19, MapTiles::maxZoom());
    }

    public function test_map_tiles_use_carto_when_a_key_is_configured(): void
    {
        config()->set('services.carto.key', 'test-carto-key');

        $this->assertSame('carto', MapTiles::provider());
        $this->assertStringContainsString('light_all', MapTiles::rasterUrl());
        $this->assertStringContainsString('key=test-carto-key', MapTiles::rasterUrl());
        $this->assertStringContainsString('dark_all', MapTiles::rasterUrl(true));
        $this->assertStringContainsString('CARTO', MapTiles::attribution());
        $this->assertSame(20, MapTiles::maxZoom());
    }

    public function test_edit_form_renders_existing_nearby_places(): void
    {
        $project = Project::factory()->create([
            'latitude' => -8.6478,
            'longitude' => 115.1385,
        ]);

        $project->nearbyPlaces()->create([
            'category' => 'beach',
            'name' => 'Existing Beach',
            'distance_meters' => 700,
            'sort_order' => 0,
        ]);

        $response = $this->actingAs($this->user)->get(route('projects.edit', $project->id));

        $response->assertOk();
        $response->assertSee('Existing Beach');
        $response->assertSee('project-location-picker', false);
        $response->assertSee('nearby_places_present', false);
    }

    public function test_public_project_page_renders_nearby_list_and_map_data(): void
    {
        $project = Project::factory()->create([
            'slug' => 'mapped-residence',
            'location' => 'Canggu, Bali',
            'latitude' => -8.6478,
            'longitude' => 115.1385,
        ]);

        $project->nearbyPlaces()->create([
            'category' => 'beach',
            'name' => 'Batu Bolong Beach',
            'distance_meters' => 1200,
            'travel_time_minutes' => 5,
            'sort_order' => 0,
        ]);

        $response = $this->get(route('public.projects.show', $project->slug));

        $response->assertOk();
        $response->assertSee('Location &amp; Nearby', false);
        $response->assertSee('Batu Bolong Beach');
        $response->assertSee('project-location-map', false);
        $response->assertSee('data-latitude="-8.6478"', false);
        $response->assertSee('google.com/maps/dir', false);
    }

    public function test_google_maps_url_uses_custom_coordinates_or_location_fallback(): void
    {
        $custom = Project::factory()->make([
            'latitude' => -8.6478,
            'longitude' => 115.1385,
            'google_maps_url' => 'https://maps.app.goo.gl/example',
        ]);
        $this->assertSame('https://maps.app.goo.gl/example', $custom->googleMapsUrl());

        $coordinates = Project::factory()->make([
            'latitude' => -8.6478,
            'longitude' => 115.1385,
            'google_maps_url' => null,
        ]);
        $this->assertStringContainsString('google.com/maps/dir', $coordinates->googleMapsUrl());
        $this->assertStringContainsString('-8.6478%2C115.1385', $coordinates->googleMapsUrl());

        $fallback = Project::factory()->make([
            'title' => 'Legacy Residence',
            'location' => 'Canggu, Bali',
            'latitude' => null,
            'longitude' => null,
            'google_maps_url' => null,
        ]);
        $this->assertStringContainsString('google.com/maps/search', $fallback->googleMapsUrl());
        $this->assertStringContainsString('Canggu%2C%20Bali', $fallback->googleMapsUrl());
    }
}
