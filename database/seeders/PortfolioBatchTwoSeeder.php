<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;

class PortfolioBatchTwoSeeder extends Seeder
{
    /**
     * Add the second batch of boarding-house projects.
     *
     * Kept separate from PortfolioSeeder so running this batch cannot overwrite
     * later dashboard edits (for example, coordinates on the first batch).
     */
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'residential-construction'],
            ['name' => 'Residential Construction']
        );

        $projects = [
            [
                'title' => 'Kost Gandamayu',
                'slug' => 'kost-gandamayu',
                'category_id' => $category->id,
                'location' => 'Benoa, Kuta Selatan, Badung, Bali',
                'description' => implode("\n\n", [
                    'A two-storey boarding house under construction in Benoa, Kuta Selatan. The building uses a white rendered facade, orange clay-tile roofs, timber windows and doors, and black metal railings, with a shaded balcony across the upper floor.',
                    'The plan places a row of letting rooms around a paved courtyard. Wide corridors, tiled wall finishes, and decorative breeze panels give the shared areas a durable, easy-clean surface. Each room has a timber door, window, and individual utility meter, with wiring and plumbing runs grouped for straightforward servicing.',
                    'The structure is built with a reinforced concrete frame, brick infill, and a concrete roof slab. An external staircase provides direct access to the upper level, while the ground-floor rooms open onto the courtyard. The site also includes a boundary wall, entrance gate, and space for motorcycle parking.',
                    'The material palette is deliberately low-maintenance: glazed floor tiles, rendered walls, powder-coated steel, and sealed timber. Deep roof overhangs protect the openings from sun and rain, and the courtyard orientation supports natural light through the shared corridors.',
                    'Landscaping and finishing works are progressing around the building. Once complete, the property will provide long-stay rooms with cross ventilation, shaded outdoor space, and a clear separation between resident circulation and service access.',
                ]),
                'image' => 'projects/kost-gandamayu/main.jpg',
                'status' => 'Ongoing',
                'client' => 'Private Owner',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kost Gandamayu, Benoa | Boarding House by SJA',
                'meta_description' => 'An ongoing two-storey boarding house in Benoa, Bali by PT Sistem Jaya Abadi, with tiled corridors, timber joinery, balconies, and a sheltered courtyard.',
                'latitude' => -8.8111210,
                'longitude' => 115.1999660,
                'gallery' => [
                    ['path' => 'projects/kost-gandamayu/facade.webp', 'alt' => 'Front facade of Kost Gandamayu under construction in Benoa'],
                    ['path' => 'projects/kost-gandamayu/side.webp', 'alt' => 'Side elevation and external staircase at Kost Gandamayu'],
                    ['path' => 'projects/kost-gandamayu/corridor.webp', 'alt' => 'Tiled interior corridor at Kost Gandamayu'],
                    ['path' => 'projects/kost-gandamayu/corridor-2.webp', 'alt' => 'Room corridor with decorative wall tiles at Kost Gandamayu'],
                    ['path' => 'projects/kost-gandamayu/courtyard.webp', 'alt' => 'Courtyard and letting rooms at Kost Gandamayu'],
                ],
                'nearby' => [
                    ['category' => 'beach', 'name' => 'Benoa Beach', 'distance_meters' => 1700, 'travel_time_minutes' => 5, 'sort_order' => 0],
                    ['category' => 'shopping', 'name' => 'Bali Collection', 'distance_meters' => 4200, 'travel_time_minutes' => 11, 'sort_order' => 1],
                    ['category' => 'healthcare', 'name' => 'BIMC Hospital Nusa Dua', 'distance_meters' => 5000, 'travel_time_minutes' => 12, 'sort_order' => 2],
                    ['category' => 'transport', 'name' => 'Ngurah Rai International Airport', 'distance_meters' => 10500, 'travel_time_minutes' => 23, 'sort_order' => 3],
                ],
            ],
            [
                'title' => 'Kost Bukit Hijau Jimbaran',
                'slug' => 'kost-bukit-hijau-jimbaran',
                'category_id' => $category->id,
                'location' => 'Jimbaran, Kuta Selatan, Badung, Bali',
                'description' => implode("\n\n", [
                    'A two-storey boarding house under construction in Jimbaran, Kuta Selatan. The project is organised around a central courtyard, with two parallel room blocks connected by open corridors and an external staircase.',
                    'The structure uses a reinforced concrete frame with brick infill and rendered walls. Timber doors and window frames are being installed, and the corridors are finished with large floor tiles. The roof slab and upper-level openings are in place, while finishing works continue across the facade and interiors.',
                    'Each letting room opens onto a covered walkway. The layout separates the two blocks with a service court and a central circulation spine, allowing deliveries, maintenance, and resident movement to operate independently. The upper level includes a shared balcony area with views across the courtyard.',
                    'The material palette combines rendered walls, concrete floors, timber joinery, and powder-coated railings. Deep overhangs and cross ventilation are designed for tropical conditions, and the courtyard brings daylight into the centre of the plan. Landscaping and the final entrance works are still in progress.',
                    'The construction sequence prioritises the structural frame, roof, and wet areas before finishes, so the building is protected from rain during the interior fit-out. Services are coordinated with the room layout to keep future maintenance simple.',
                ]),
                'image' => 'projects/kost-bukit-hijau-jimbaran/main.jpg',
                'status' => 'Ongoing',
                'client' => 'Private Owner',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kost Bukit Hijau, Jimbaran | Boarding House by SJA',
                'meta_description' => 'An ongoing two-storey boarding house in Jimbaran, Bali by PT Sistem Jaya Abadi, with a concrete frame, tiled corridors, timber doors, and a central courtyard.',
                'latitude' => -8.7977710,
                'longitude' => 115.1599430,
                'gallery' => [
                    ['path' => 'projects/kost-bukit-hijau-jimbaran/facade.webp', 'alt' => 'Concrete facade and timber openings at Kost Bukit Hijau Jimbaran'],
                    ['path' => 'projects/kost-bukit-hijau-jimbaran/frontage.webp', 'alt' => 'Timber doors and rendered frontage at Kost Bukit Hijau Jimbaran'],
                    ['path' => 'projects/kost-bukit-hijau-jimbaran/stairs.webp', 'alt' => 'External concrete staircase at Kost Bukit Hijau Jimbaran'],
                    ['path' => 'projects/kost-bukit-hijau-jimbaran/stairs-2.webp', 'alt' => 'Side facade and staircase at Kost Bukit Hijau Jimbaran'],
                ],
                'nearby' => [
                    ['category' => 'beach', 'name' => 'Jimbaran Beach', 'distance_meters' => 1600, 'travel_time_minutes' => 5, 'sort_order' => 0],
                    ['category' => 'dining', 'name' => 'Kedonganan Fish Market', 'distance_meters' => 2800, 'travel_time_minutes' => 8, 'sort_order' => 1],
                    ['category' => 'healthcare', 'name' => 'BIMC Hospital Kuta', 'distance_meters' => 6500, 'travel_time_minutes' => 16, 'sort_order' => 2],
                    ['category' => 'education', 'name' => 'Udayana University', 'distance_meters' => 7000, 'travel_time_minutes' => 17, 'sort_order' => 3],
                    ['category' => 'transport', 'name' => 'Ngurah Rai International Airport', 'distance_meters' => 8000, 'travel_time_minutes' => 18, 'sort_order' => 4],
                ],
            ],
            [
                'title' => 'Kos D-Mundeh',
                'slug' => 'kos-d-mundeh',
                'category_id' => $category->id,
                'location' => 'Benoa, Kuta Selatan, Badung, Bali',
                'description' => implode("\n\n", [
                    'A completed two-storey boarding house in Benoa, Kuta Selatan. The building has a grey rendered facade, black steel railings, air-conditioned rooms, and a gated entrance with paired statues and a paved forecourt.',
                    'The plan places rooms along an open corridor on both levels. Each room has a timber door, window, air-conditioning unit, and individual utility meter. Upper rooms open onto a continuous balcony with planted pots, while the ground floor connects directly to the paved parking area.',
                    'A lightweight canopy provides covered parking for motorcycles, separated from the resident walkway. The forecourt is paved with grey blocks and edged with planting, giving the property a clean, low-maintenance entrance. A boundary wall and steel gate provide security and a clear threshold from the street.',
                    'The building is now occupied. Durable tiles, rendered walls, powder-coated steel, and tropical planting keep the property practical to operate, while the balconies and open corridors provide ventilation and outdoor space for tenants.',
                    'The project was delivered as a turnkey boarding house, with structural works, architectural finishes, electrical and plumbing services, and external landscaping coordinated by one team.',
                ]),
                'image' => 'projects/kos-d-mundeh/main.jpg',
                'status' => 'Completed',
                'client' => 'Kos D-Mundeh',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kos D-Mundeh, Benoa | Boarding House by SJA',
                'meta_description' => 'A completed two-storey boarding house in Benoa, Bali by PT Sistem Jaya Abadi, with air-conditioned rooms, balconies, covered parking, and a gated entrance.',
                'latitude' => -8.8085450,
                'longitude' => 115.2026980,
                'gallery' => [
                    ['path' => 'projects/kos-d-mundeh/entrance.webp', 'alt' => 'Gated entrance and forecourt at Kos D-Mundeh'],
                    ['path' => 'projects/kos-d-mundeh/sign.webp', 'alt' => 'Kos D-Mundeh entrance sign and gate'],
                    ['path' => 'projects/kos-d-mundeh/courtyard.webp', 'alt' => 'Two-storey room blocks and covered parking at Kos D-Mundeh'],
                    ['path' => 'projects/kos-d-mundeh/garden.webp', 'alt' => 'Garden, paving, and parking canopy at Kos D-Mundeh'],
                ],
                'nearby' => [
                    ['category' => 'beach', 'name' => 'Benoa Beach', 'distance_meters' => 1500, 'travel_time_minutes' => 5, 'sort_order' => 0],
                    ['category' => 'shopping', 'name' => 'Bali Collection', 'distance_meters' => 3800, 'travel_time_minutes' => 10, 'sort_order' => 1],
                    ['category' => 'healthcare', 'name' => 'BIMC Hospital Nusa Dua', 'distance_meters' => 4500, 'travel_time_minutes' => 11, 'sort_order' => 2],
                    ['category' => 'transport', 'name' => 'Ngurah Rai International Airport', 'distance_meters' => 10000, 'travel_time_minutes' => 22, 'sort_order' => 3],
                ],
            ],
            [
                'title' => 'Kost Kedaung',
                'slug' => 'kost-kedaung',
                'category_id' => $category->id,
                'location' => 'Benoa, Kuta Selatan, Badung, Bali',
                'description' => implode("\n\n", [
                    'A two-storey boarding house under construction in Benoa, Kuta Selatan. The building forms a U-shaped courtyard with a continuous balcony, large glass doors, cream and peach wall finishes, and a pitched orange-tile roof.',
                    'The ground floor opens onto the courtyard through full-height glass doors, while the upper level uses a black steel railing and a covered corridor. Decorative breeze-block panels, stone-clad columns, and wall-mounted lanterns give the facade a distinct tropical character. A carved Balinese shrine sits within the entrance area.',
                    'The rooms are finished with large-format wall tiles, timber wardrobes, desks, and compact kitchenettes. Wet areas and service points are grouped for straightforward maintenance, and the corridor layout keeps resident circulation separate from the courtyard.',
                    'The structural frame, roof, and glazing are in place. Current works focus on the courtyard paving, landscaping, and final finishes. Once complete, the U-shaped plan will provide sheltered outdoor space, cross ventilation, and a clear central gathering area for tenants.',
                    'The material palette combines ceramic tiles, rendered walls, natural stone, timber, and black metalwork, selected for durability in a coastal climate.',
                ]),
                'image' => 'projects/kost-kedaung/main.jpg',
                'status' => 'Ongoing',
                'client' => 'Private Owner',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kost Kedaung, Benoa | Boarding House by SJA',
                'meta_description' => 'An ongoing two-storey boarding house in Benoa, Bali by PT Sistem Jaya Abadi, with a U-shaped courtyard, glass doors, tiled corridors, and timber-finished rooms.',
                'latitude' => -8.8044590,
                'longitude' => 115.1996380,
                'gallery' => [
                    ['path' => 'projects/kost-kedaung/courtyard.webp', 'alt' => 'U-shaped courtyard and glass doors at Kost Kedaung'],
                    ['path' => 'projects/kost-kedaung/frontage.webp', 'alt' => 'Two-storey frontage and orange roof at Kost Kedaung'],
                    ['path' => 'projects/kost-kedaung/corridor.webp', 'alt' => 'Upper corridor with breeze-block panels at Kost Kedaung'],
                    ['path' => 'projects/kost-kedaung/room.webp', 'alt' => 'Finished room with timber wardrobe and desk at Kost Kedaung'],
                    ['path' => 'projects/kost-kedaung/room-2.webp', 'alt' => 'Guest room with bed and balcony access at Kost Kedaung'],
                    ['path' => 'projects/kost-kedaung/entrance.webp', 'alt' => 'Entrance gate and Balinese shrine at Kost Kedaung'],
                ],
                'nearby' => [
                    ['category' => 'beach', 'name' => 'Benoa Beach', 'distance_meters' => 1400, 'travel_time_minutes' => 4, 'sort_order' => 0],
                    ['category' => 'shopping', 'name' => 'Bali Collection', 'distance_meters' => 3600, 'travel_time_minutes' => 9, 'sort_order' => 1],
                    ['category' => 'healthcare', 'name' => 'BIMC Hospital Nusa Dua', 'distance_meters' => 4300, 'travel_time_minutes' => 10, 'sort_order' => 2],
                    ['category' => 'transport', 'name' => 'Ngurah Rai International Airport', 'distance_meters' => 9800, 'travel_time_minutes' => 21, 'sort_order' => 3],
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
