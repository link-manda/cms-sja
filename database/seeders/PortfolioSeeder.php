<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Seed the first real portfolio projects.
     *
     * The seeder is idempotent by project slug, so it can be run again
     * without creating duplicate entries or gallery rows.
     */
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Villa Development', 'slug' => 'villa-development'],
            ['name' => 'Residential Construction', 'slug' => 'residential-construction'],
            ['name' => 'Commercial Building', 'slug' => 'commercial-building'],
            ['name' => 'Infrastructure Works', 'slug' => 'infrastructure-works'],
        ])->mapWithKeys(function (array $category): array {
            $model = Category::firstOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name']]
            );

            return [$category['slug'] => $model];
        });

        $projects = [
            [
                'title' => 'Kost Perintis Utama',
                'slug' => 'kost-perintis-utama',
                'category_id' => $categories['residential-construction']->id,
                'location' => 'Perintis Utama, Bali',
                'description' => implode("\n\n", [
                    'A two-storey boarding house in Bali, designed for long-term tenants who need a quiet, well-managed place to live. The building brings together compact private rooms, wide shared corridors, and outdoor areas that support daily routines.',
                    'The facade uses white rendered walls, timber doors and windows, and black metal railings. A paved courtyard and a small Balinese shrine give the entrance a clear sense of place. A covered canopy provides parking for motorcycles and a car, separated from the pedestrian route.',
                    'Each room has its own utility meter and a sheltered entry. Glazed tiles, deep roof overhangs, and cross ventilation keep the corridors bright and comfortable in tropical weather. On the upper level, a shared balcony lounge with timber seating and a glass railing offers an outdoor space for residents.',
                    'The ground-floor lobby uses timber sofas, stone columns, and a carved Balinese panel as the main gathering area. Planting, drainage, and service access are integrated into the layout so the building can be maintained without disturbing tenants.',
                    'The room layout keeps private spaces compact and gives each tenant a clear entry, window, and meter point. Shared corridors are wide enough for movement, deliveries, and routine maintenance. Plumbing and electrical runs are grouped for straightforward servicing, while the parking canopy is separated from the residential walkway.',
                    'Durable finishes throughout the building include rendered walls, glazed floor tiles, powder-coated metal, and rot-resistant timber. Landscape planting softens the paved areas and helps manage runoff, while the shrine and lobby give the property a recognisable identity for tenants and visitors.',
                ]),
                'image' => 'projects/kost-perintis-utama/main.jpg',
                'status' => 'Completed',
                'client' => 'Private Owner',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kost Perintis Utama | Boarding House in Bali',
                'meta_description' => 'A two-storey boarding house by PT Sistem Jaya Abadi with covered parking, shared balconies, a planted courtyard, and durable tropical finishes.',
                'latitude' => null,
                'longitude' => null,
                'gallery' => [
                    ['path' => 'projects/kost-perintis-utama/parking.webp', 'alt' => 'Covered motorcycle and car parking at Kost Perintis Utama'],
                    ['path' => 'projects/kost-perintis-utama/balcony.webp', 'alt' => 'Shared balcony lounge at Kost Perintis Utama'],
                    ['path' => 'projects/kost-perintis-utama/lobby.webp', 'alt' => 'Lobby with timber sofas and carved Balinese panel at Kost Perintis Utama'],
                    ['path' => 'projects/kost-perintis-utama/balcony-2.webp', 'alt' => 'Upper-floor balcony seating at Kost Perintis Utama'],
                ],
                'nearby' => [],
            ],
            [
                'title' => 'Kost Cendrawasih',
                'slug' => 'kost-cendrawasih',
                'category_id' => $categories['residential-construction']->id,
                'location' => 'Jl. Cendrawasih No.9, Benoa, Kuta Selatan, Badung, Bali',
                'description' => implode("\n\n", [
                    'A single-storey boarding house on Jalan Cendrawasih in Benoa, Kuta Selatan. The project combines a row of letting rooms with a shared courtyard, a traditional Balinese pavilion, and a planted garden.',
                    'The building has white rendered walls, timber doors and windows, and a stone-clad base. Carved panels above the doors and a traditional roofed gate tie the new building to the local architectural language. A paved courtyard connects the rooms, the pavilion, and the entrance.',
                    'Each room opens onto a sheltered walkway. Deep roof overhangs and cross ventilation keep the walkways and rooms comfortable, while the garden and pavilion provide shaded outdoor space for residents. Motorcycles park within the site, separated from the main walkway.',
                    'The entrance gate uses stone pillars, dark timber doors, and a carved roof. Inside, the shared areas are finished with durable tiles and low-maintenance planting, making the property practical to operate and easy to maintain.',
                    'The room rows are set back from the courtyard, creating a shaded transition between private and shared space. Windows and doors are positioned for cross ventilation, and the stone base protects the lower walls from splash and damp. The pavilion provides a shaded outdoor room for meetings, meals, or quiet work.',
                    'The gate and boundary wall create a clear threshold from the street. Inside, the paving, planting, and drainage are detailed for daily use, with space for motorcycles away from the rooms. The result is a small rental property that is easy to supervise, clean, and maintain.',
                ]),
                'image' => 'projects/kost-cendrawasih/main.jpg',
                'status' => 'Completed',
                'client' => 'Intan Kost',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kost Cendrawasih, Benoa | Boarding House by SJA',
                'meta_description' => 'A single-storey boarding house in Benoa, Bali by PT Sistem Jaya Abadi, with a Balinese pavilion, planted courtyard, and covered motorcycle parking.',
                'latitude' => -8.8087840,
                'longitude' => 115.1999510,
                'gallery' => [
                    ['path' => 'projects/kost-cendrawasih/pavilion.webp', 'alt' => 'Balinese pavilion and garden at Kost Cendrawasih'],
                    ['path' => 'projects/kost-cendrawasih/rooms.webp', 'alt' => 'Boarding house rooms and walkway at Kost Cendrawasih'],
                    ['path' => 'projects/kost-cendrawasih/frontage.webp', 'alt' => 'Front facade and parking area at Kost Cendrawasih'],
                    ['path' => 'projects/kost-cendrawasih/entrance.webp', 'alt' => 'Traditional Balinese entrance gate at Kost Cendrawasih'],
                ],
                'nearby' => [
                    ['category' => 'beach', 'name' => 'Benoa Beach', 'distance_meters' => 2000, 'travel_time_minutes' => 6, 'sort_order' => 0],
                    ['category' => 'shopping', 'name' => 'Bali Collection', 'distance_meters' => 4500, 'travel_time_minutes' => 12, 'sort_order' => 1],
                    ['category' => 'healthcare', 'name' => 'BIMC Hospital Nusa Dua', 'distance_meters' => 5000, 'travel_time_minutes' => 12, 'sort_order' => 2],
                    ['category' => 'transport', 'name' => 'Ngurah Rai International Airport', 'distance_meters' => 10000, 'travel_time_minutes' => 22, 'sort_order' => 3],
                ],
            ],
            [
                'title' => 'Karang Graha Homestay',
                'slug' => 'karang-graha-homestay',
                'category_id' => $categories['commercial-building']->id,
                'location' => 'Benoa, Kuta Selatan, Badung, Bali',
                'description' => implode("\n\n", [
                    'A two-storey homestay in Benoa, Kuta Selatan, organised around a central swimming pool and a planted courtyard. The project includes guest rooms, balconies, a front office, and shared outdoor areas for short stays.',
                    'The building forms a protected courtyard around the pool. White walls, dark timber railings, stone columns, and full-height glazing create a calm tropical character. Rooms on both levels open onto terraces or balconies, with timber seating and views across the water.',
                    'The entrance uses a carved timber door frame, a traditional roof, and a pair of sculptural planters. Inside, the lobby and circulation areas are finished with polished tiles and warm timber, with carved details and a clear front-office sign.',
                    'The pool terrace is edged with stone and planting, with sun loungers and a small garden. Service areas, parking, and drainage are kept separate from the guest routes, so the courtyard remains quiet and uncluttered.',
                    'Guest rooms are arranged on two levels around the pool, with shaded terraces and balconies that give each room an outdoor extension. The layout separates guest circulation from service access, and the front office sits close to the entrance for check-in and daily operations.',
                    'The pool and courtyard are the focus of the project. Stone edges, planting beds, and a compact garden screen the neighbouring buildings while keeping the space open to the sky. Durable tiles and treated timber are used in the wet areas, and drainage is integrated into the terrace design.',
                ]),
                'image' => 'projects/karang-graha-homestay/main.jpg',
                'status' => 'Completed',
                'client' => 'Karang Graha Homestay',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Karang Graha Homestay, Benoa | PT Sistem Jaya Abadi',
                'meta_description' => 'A two-storey homestay in Benoa, Bali by PT Sistem Jaya Abadi, built around a pool courtyard with guest balconies, tropical planting, and carved timber details.',
                'latitude' => -8.8060480,
                'longitude' => 115.2242580,
                'gallery' => [
                    ['path' => 'projects/karang-graha-homestay/entrance.webp', 'alt' => 'Carved timber entrance at Karang Graha Homestay'],
                    ['path' => 'projects/karang-graha-homestay/pool-courtyard.webp', 'alt' => 'Swimming pool courtyard at Karang Graha Homestay'],
                    ['path' => 'projects/karang-graha-homestay/balcony.webp', 'alt' => 'Guest balcony overlooking the pool at Karang Graha Homestay'],
                    ['path' => 'projects/karang-graha-homestay/guest-room.webp', 'alt' => 'Guest room interior at Karang Graha Homestay'],
                    ['path' => 'projects/karang-graha-homestay/frontage.webp', 'alt' => 'Front facade and garden at Karang Graha Homestay'],
                ],
                'nearby' => [
                    ['category' => 'beach', 'name' => 'Benoa Beach', 'distance_meters' => 1500, 'travel_time_minutes' => 5, 'sort_order' => 0],
                    ['category' => 'shopping', 'name' => 'Bali Collection', 'distance_meters' => 3500, 'travel_time_minutes' => 9, 'sort_order' => 1],
                    ['category' => 'healthcare', 'name' => 'BIMC Hospital Nusa Dua', 'distance_meters' => 4500, 'travel_time_minutes' => 11, 'sort_order' => 2],
                    ['category' => 'transport', 'name' => 'Ngurah Rai International Airport', 'distance_meters' => 11000, 'travel_time_minutes' => 24, 'sort_order' => 3],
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

            foreach ($nearby as $place) {
                $project->nearbyPlaces()->updateOrCreate(
                    ['name' => $place['name']],
                    $place
                );
            }
        }
    }
}
