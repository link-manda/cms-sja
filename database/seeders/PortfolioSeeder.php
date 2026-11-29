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
    public function run(bool $copyOnly = false): void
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
                    'Built for steady long-term occupancy in Bali, Kost Perintis Utama is a two-storey boarding house that pairs compact private rooms with wide, easy-to-navigate shared spaces. Every element of the layout is planned around quiet daily living and straightforward building management.',
                    'The exterior finishes combine white rendered walls, timber doors and windows, and matte-black steel railings. At the front, a paved forecourt and traditional Balinese shrine establish a welcoming arrival, while a covered canopy separates car and motorcycle parking cleanly from the resident walkway.',
                    'Each room is equipped with a sheltered entry and an individual electricity meter, with plumbing and electrical lines grouped into accessible service zones. Deep roof overhangs, glazed floor tiles, and cross ventilation keep corridors bright and cool throughout the year. Upstairs, residents share an open balcony lounge fitted with timber seating and glass balustrades.',
                    'On the ground floor, a communal lobby with stone columns, timber seating, and a carved Balinese relief panel anchors the entrance. Integrated drainage, perimeter planting, and rot-resistant materials keep upkeep simple without disrupting tenants.',
                ]),
                'image' => 'projects/kost-perintis-utama/main.jpg',
                'status' => 'Completed',
                'client' => 'Private Owner',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kost Perintis Utama | Bali Boarding House Contractor',
                'meta_description' => 'Completed two-storey boarding house in Bali by PT Sistem Jaya Abadi with covered parking, shared balcony lounge, grouped MEP utilities, and tropical finishes.',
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
                    'Set along Jalan Cendrawasih in Benoa, Kuta Selatan, Kost Cendrawasih is a single-storey rental property that blends practical boarding-house rooms with traditional Balinese architectural character. A paved central courtyard links the row of rooms directly to a planted garden and an open-air Balinese pavilion.',
                    'White rendered walls, timber openings, and carved reliefs above the doorways tie the build to local craftsmanship. Along the lower facade, natural stone cladding protects the walls from rain splash and ground moisture, while a stone-pillared entrance gate with dark timber doors and a carved roof defines a private boundary from the street.',
                    'Rooms are set back behind a sheltered verandah, giving tenants a cool transition between private quarters and communal grounds. Deep eaves and aligned window openings encourage cross ventilation, and the shaded pavilion works naturally as a shared spot for dining, conversation, or quiet work.',
                    'Dedicated on-site motorcycle parking sits clear of the main walkway, while hardwearing floor tiles, integrated courtyard drainage, and low-maintenance tropical planting keep daily operations straightforward for the owner.',
                ]),
                'image' => 'projects/kost-cendrawasih/main.jpg',
                'status' => 'Completed',
                'client' => 'Intan Kost',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kost Cendrawasih Benoa | Bali Rental Property Build',
                'meta_description' => 'Single-storey boarding house in Benoa, Bali built by PT Sistem Jaya Abadi with a Balinese pavilion, stone-clad base, garden courtyard, and covered parking.',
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
                    'Karang Graha Homestay is a two-storey hospitality build in Benoa, Kuta Selatan, arranged around a central swimming pool and lush courtyard. Designed for short-stay travellers near Nusa Dua and Benoa Beach, the layout places guest comfort and calm visual privacy at the centre of the site.',
                    'The massing wraps around the pool to screen neighbouring properties while keeping the courtyard open to daylight and breeze. White rendered walls, stone columns, dark timber railings, and full-height glazing establish a refined tropical atmosphere. Every room on both levels opens onto a shaded terrace or balcony with timber seating overlooking the water.',
                    'Guests arrive through a carved timber portal under a traditional roof flanked by sculptural planters. Inside, polished floor tiles, warm woodwork, and a clearly marked reception desk sit near the entrance so check-ins and daily operations run smoothly without disturbing the courtyard.',
                    'Around the pool deck, natural stone coping, weather-treated timber, and compact garden borders soften the hardscape. Terrace drainage is built flush into the paving, and parking plus back-of-house service routes remain cleanly separated from guest circulation.',
                ]),
                'image' => 'projects/karang-graha-homestay/main.jpg',
                'status' => 'Completed',
                'client' => 'Karang Graha Homestay',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Karang Graha Homestay Benoa | Hospitality Build Bali',
                'meta_description' => 'Two-storey pool courtyard homestay in Benoa, Bali built by PT Sistem Jaya Abadi with guest balconies, reception lobby, stone decking, and carved timberwork.',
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
            if ($copyOnly) {
                Project::where('slug', $data['slug'])->update([
                    'description' => $data['description'],
                    'meta_title' => $data['meta_title'],
                    'meta_description' => $data['meta_description'],
                ]);

                continue;
            }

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
