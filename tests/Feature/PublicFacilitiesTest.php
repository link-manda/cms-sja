<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicFacilitiesTest extends TestCase
{
    use RefreshDatabase;

    private function facilities(): array
    {
        return [
            [
                'icon' => 'ac_unit',
                'label' => [
                    'en' => 'Air conditioning (AC)',
                    'id' => 'AC',
                    'es' => 'Aire acondicionado',
                    'ru' => 'Кондиционер',
                ],
            ],
            [
                'icon' => 'local_parking',
                'label' => [
                    'en' => 'Motorcycle parking',
                    'id' => 'Parkir motor',
                    'es' => 'Aparcamiento de motos',
                    'ru' => 'Парковка для байков',
                ],
            ],
        ];
    }

    public function test_rental_listing_renders_facilities_inside_the_offer_card(): void
    {
        $project = Project::factory()->create([
            'title' => 'Furnished Rental',
            'slug' => 'furnished-rental',
            'description' => 'A furnished rental property.',
            'status' => 'Completed',
            'is_for_sale_or_rent' => true,
            'property_type' => 'Rent',
            'price' => 2000000,
            'has_facilities' => true,
            'facilities' => $this->facilities(),
        ]);

        $response = $this->get('/id/case-study/'.$project->slug);

        $response->assertOk();
        $response->assertSee('Penawaran Properti Sewa');
        $response->assertSee('Fasilitas');
        $response->assertSee('AC');
        $response->assertSee('Parkir motor');
        $response->assertSee('ac_unit');
        $response->assertSee('local_parking');
        $response->assertSee('"amenityFeature"', false);
        $response->assertSee('"name":"AC"', false);
        $response->assertSee('"name":"Parkir motor"', false);
    }

    public function test_regular_construction_project_renders_a_standalone_facilities_card(): void
    {
        $project = Project::factory()->create([
            'title' => 'Regular Residence',
            'slug' => 'regular-residence',
            'description' => 'A regular construction project.',
            'status' => 'Completed',
            'is_for_sale_or_rent' => false,
            'has_facilities' => true,
            'facilities' => $this->facilities(),
        ]);

        $response = $this->get('/id/case-study/'.$project->slug);

        $response->assertOk();
        $response->assertSee('id="facilities"', false);
        $response->assertSee('Fasilitas Properti');
        $response->assertSee('AC');
        $response->assertDontSee('Penawaran Properti Sewa');
    }

    public function test_disabled_facilities_are_not_rendered(): void
    {
        $project = Project::factory()->create([
            'title' => 'Hidden Facilities',
            'slug' => 'hidden-facilities',
            'description' => 'Description without a facilities section.',
            'status' => 'Completed',
            'has_facilities' => false,
            'facilities' => [
                [
                    'icon' => 'ac_unit',
                    'label' => ['en' => 'Unique Facility Label', 'id' => 'Label Fasilitas Unik'],
                ],
            ],
        ]);

        $response = $this->get('/id/case-study/'.$project->slug);

        $response->assertOk();
        $response->assertDontSee('id="facilities"', false);
        $response->assertDontSee('Label Fasilitas Unik');
        $response->assertDontSee('"amenityFeature"', false);
    }

    public function test_facility_labels_are_localized_and_fall_back_to_english(): void
    {
        $project = Project::factory()->create([
            'title' => 'Localized Facilities',
            'slug' => 'localized-facilities',
            'description' => 'A project with localized facilities.',
            'status' => 'Completed',
            'has_facilities' => true,
            'facilities' => [
                [
                    'icon' => 'ac_unit',
                    'label' => [
                        'en' => 'Air conditioning (AC)',
                        'es' => 'Aire acondicionado',
                        'ru' => 'Кондиционер',
                    ],
                ],
            ],
        ]);

        $spanish = $this->get('/es/case-study/'.$project->slug);
        $spanish->assertOk();
        $spanish->assertSee('Aire acondicionado');

        $russian = $this->get('/ru/case-study/'.$project->slug);
        $russian->assertOk();
        $russian->assertSee('Кондиционер');

        $indonesian = $this->get('/id/case-study/'.$project->slug);
        $indonesian->assertOk();
        $indonesian->assertSee('Air conditioning (AC)');
    }
}
