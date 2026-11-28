<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;

class PortfolioBatchThreeSeeder extends Seeder
{
    /**
     * Add the guest house and homestay that share an owner and neighbourhood
     * with the boarding-house projects.
     */
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'commercial-building'],
            ['name' => 'Commercial Building']
        );

        $projects = [
            [
                'title' => 'Guest House Perintis',
                'slug' => 'guest-house-perintis',
                'category_id' => $category->id,
                'location' => 'Perintis Utama, Bali',
                'description' => implode("\n\n", [
                    'A two-storey guest house under construction in the Perintis Utama area of Bali. The building uses a reinforced concrete frame, rendered walls, a hipped clay-tile roof, and wide open terraces on the upper level.',
                    'The facade combines large window openings, breeze-block screens, and deep roof overhangs. The upper floor is set back behind a continuous terrace, giving the guest rooms shade and outdoor access. The ground floor is organised around an entrance court and a sheltered drop-off area.',
                    'The structure is built with a concrete frame, brick infill, and a pitched roof. Scaffolding and material storage occupy the front court while roof tiling, wall finishing, and glazing are completed. Services are being roughed in before the final finishes.',
                    'The material palette combines rendered walls, ceramic tiles, timber doors, and powder-coated metalwork. Breeze-block panels provide privacy and cross ventilation without closing the facade. Landscaping and the entrance gate are part of the same construction phase.',
                    'Once complete, the property will operate as a guest house with a clear arrival sequence, shaded terraces, and a direct relationship between the rooms and the outdoor areas.',
                ]),
                'image' => 'projects/guest-house-perintis/main.jpg',
                'status' => 'Ongoing',
                'client' => 'Private Owner',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Guest House Perintis, Bali | PT Sistem Jaya Abadi',
                'meta_description' => 'An ongoing two-storey guest house in Bali by PT Sistem Jaya Abadi, with a tiled hip roof, breeze-block screens, open terraces, and a reinforced concrete frame.',
                'latitude' => null,
                'longitude' => null,
                'gallery' => [
                    ['path' => 'projects/guest-house-perintis/entrance.webp', 'alt' => 'Entrance gate and landscaped frontage at Guest House Perintis'],
                    ['path' => 'projects/guest-house-perintis/side.webp', 'alt' => 'Side elevation and breeze-block screens at Guest House Perintis'],
                    ['path' => 'projects/guest-house-perintis/facade.webp', 'alt' => 'Two-storey facade under construction at Guest House Perintis'],
                    ['path' => 'projects/guest-house-perintis/frontage.webp', 'alt' => 'Open upper terrace and roof structure at Guest House Perintis'],
                ],
                'nearby' => [],
            ],
            [
                'title' => 'Kedaung Homestay',
                'slug' => 'kedaung-homestay',
                'category_id' => $category->id,
                'location' => 'Benoa, Kuta Selatan, Badung, Bali',
                'description' => implode("\n\n", [
                    'A single-storey homestay under construction in Benoa, Kuta Selatan. The building forms a shallow U around a planted courtyard, with a flat roof, concrete walls, and breeze-block screens at the entrance.',
                    'The plan places guest rooms along the courtyard edge, with a covered walkway connecting the entrance, shared areas, and rooms. Large openings and breeze-block panels provide cross ventilation and privacy while keeping the interiors connected to the garden.',
                    'The structure is built with a reinforced concrete frame, brick infill, and a concrete roof slab. The shell is complete, and current works include wall finishing, glazing, plumbing, and electrical rough-in. Material storage and site access are kept within the courtyard during construction.',
                    'The material palette combines rendered walls, ceramic tiles, timber doors, and painted metalwork. Existing trees are retained around the site, and the courtyard is designed to bring daylight and greenery into the centre of the plan.',
                    'Once complete, the homestay will provide a small collection of guest rooms, a shaded communal area, and a quiet garden setting close to Benoa.',
                ]),
                'image' => 'projects/kedaung-homestay/main.jpg',
                'status' => 'Ongoing',
                'client' => 'Private Owner',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kedaung Homestay, Benoa | PT Sistem Jaya Abadi',
                'meta_description' => 'An ongoing single-storey homestay in Benoa, Bali by PT Sistem Jaya Abadi, with a U-shaped courtyard, concrete shell, breeze-block screens, and tropical planting.',
                'latitude' => null,
                'longitude' => null,
                'gallery' => [
                    ['path' => 'projects/kedaung-homestay/facade.webp', 'alt' => 'Single-storey homestay building and courtyard at Kedaung Homestay'],
                    ['path' => 'projects/kedaung-homestay/side.webp', 'alt' => 'Side elevation and concrete shell at Kedaung Homestay'],
                    ['path' => 'projects/kedaung-homestay/courtyard.webp', 'alt' => 'U-shaped courtyard and retained trees at Kedaung Homestay'],
                    ['path' => 'projects/kedaung-homestay/entrance.webp', 'alt' => 'Breeze-block entrance and room opening at Kedaung Homestay'],
                ],
                'nearby' => [
                    ['category' => 'beach', 'name' => 'Benoa Beach', 'distance_meters' => 1500, 'travel_time_minutes' => 5, 'sort_order' => 0],
                    ['category' => 'shopping', 'name' => 'Bali Collection', 'distance_meters' => 3800, 'travel_time_minutes' => 10, 'sort_order' => 1],
                    ['category' => 'healthcare', 'name' => 'BIMC Hospital Nusa Dua', 'distance_meters' => 4500, 'travel_time_minutes' => 11, 'sort_order' => 2],
                    ['category' => 'transport', 'name' => 'Ngurah Rai International Airport', 'distance_meters' => 10000, 'travel_time_minutes' => 22, 'sort_order' => 3],
                ],
            ],
        ];

        foreach ($projects as $data) {
            $gallery = $data['gallery'];
            $nearby = $data['nearby'];
            unset($data['gallery'], $data['nearby']);

            $project = Project::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            foreach ($gallery as $image) {
                $project->images()->updateOrCreate(
                    ['image_path' => $image['path']],
                    [
                        'type' => 'image',
                        'storage_disk' => 'public',
                        'alt_text' => $image['alt'],
                    ]
                );
            }

            $project->images()
                ->where('image_path', 'like', 'projects/'.$data['slug'].'/%')
                ->whereNotIn('image_path', array_column($gallery, 'path'))
                ->delete();

            foreach ($nearby as $place) {
                $project->nearbyPlaces()->updateOrCreate(
                    ['name' => $place['name']],
                    $place
                );
            }
        }
    }
}
