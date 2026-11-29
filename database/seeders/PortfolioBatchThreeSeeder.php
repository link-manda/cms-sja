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
    public function run(bool $copyOnly = false): void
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
                    'Under construction in the Perintis Utama area of Bali, Guest House Perintis is a two-storey hospitality build centred on breezy upper terraces and a clear, welcoming arrival sequence. A reinforced concrete frame, rendered masonry walls, and a hipped terracotta clay-tile roof establish a sturdy tropical silhouette.',
                    'On the upper storey, guest rooms are set back behind a wide continuous terrace, giving each unit deep shade and private outdoor space. Downstairs, the plan opens onto an entrance forecourt and sheltered drop-off zone designed for smooth guest arrivals.',
                    'Wide window openings and perforated breeze-block (roster) screens work together to maintain guest privacy while drawing natural cross ventilation through the facade. Structural framing, brickwork, and roof carpentry are up, with roof tiling, wall plastering, glazing, and MEP rough-in advancing on schedule.',
                    'Durable ceramic tiles, solid timber doors, powder-coated metalwork, entrance gates, and site landscaping are integrated into the same build contract so the guest house transitions cleanly into commercial operation upon handover.',
                ]),
                'image' => 'projects/guest-house-perintis/main.jpg',
                'status' => 'Ongoing',
                'client' => 'Private Owner',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Guest House Perintis Bali | Hospitality Contractor',
                'meta_description' => 'Ongoing two-storey guest house construction in Bali by PT Sistem Jaya Abadi with hipped clay roof, wide upper terraces, roster screens, and concrete frame.',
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
                    'Set in a quiet pocket of Benoa, Kuta Selatan, Kedaung Homestay is a single-storey flat-roof hospitality project wrapped in an open U-shape around a planted garden courtyard. Mature trees around the plot have been preserved from the start to give the completed homestay immediate shade and greenery.',
                    'Guest rooms line the courtyard perimeter behind a sheltered walkway linking the entrance, communal lounge, and private suites. Large glazed openings and decorative roster screens at the entrance balance guest privacy with natural daylight and tropical airflow.',
                    'The structural shell, comprising a reinforced concrete frame, brick masonry infill, and monolithic concrete roof slab, is now complete. Active site works are progressing through wall rendering, glazing installation, and concealed electrical and plumbing rough-in.',
                    'Finished with rendered walls, ceramic flooring, timber doors, and coated metalwork, the completed property will offer a calm, easy-to-manage garden homestay just minutes from Benoa Beach and Nusa Dua.',
                ]),
                'image' => 'projects/kedaung-homestay/main.jpg',
                'status' => 'Ongoing',
                'client' => 'Private Owner',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kedaung Homestay Benoa | Boutique Homestay Build Bali',
                'meta_description' => 'Ongoing single-storey flat-roof homestay in Benoa, Bali by PT Sistem Jaya Abadi with U-shaped garden courtyard, concrete slab structure, and roster facade.',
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
