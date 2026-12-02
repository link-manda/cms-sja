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
    public function run(bool $copyOnly = false, ?string $onlySlug = null): void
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
                    'Kost Gandamayu is a two-storey boarding house for rent in Benoa, Kuta Selatan, Bali, available from Rp 2.000.000 per month. Ready to move into, each room comes fully equipped with air conditioning and essential living facilities for professionals, hospitality staff, and long-term residents looking for a clean, quiet home near Nusa Dua.',
                    '### Complete Room Facilities',
                    implode("\n", [
                        '- Air conditioning (AC) installed in every room for year-round tropical comfort',
                        '- Ready-to-use bed with mattress and wardrobe for practical move-in living',
                        '- Private en-suite bathroom with clean ceramic finishes',
                        '- Individual electricity meter per room for transparent utility control',
                        '- Timber doors and windows designed for natural daylight and steady airflow',
                    ]),
                    '### Building & Shared Amenities',
                    implode("\n", [
                        '- Two-storey reinforced concrete building built by PT Sistem Jaya Abadi for coastal durability',
                        '- Shaded upper-level balcony and bright tiled corridors with decorative ventilation blocks (roster)',
                        '- Paved front courtyard, perimeter security walls, and a gated entrance',
                        '- Dedicated on-site motorcycle parking kept clear of resident walkways',
                    ]),
                    '### Strategic Location in Benoa, South Kuta',
                    'Positioned in a calm residential pocket of Benoa, Kost Gandamayu offers quick access to Benoa Beach (5 minutes), Bali Collection Nusa Dua (11 minutes), BIMC Hospital Nusa Dua (12 minutes), and Ngurah Rai International Airport (23 minutes). Contact our team via WhatsApp to check room availability or arrange a viewing.',
                ]),
                'image' => 'projects/kost-gandamayu/main.jpg',
                'status' => 'Completed',
                'client' => 'Private Owner',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kost Gandamayu Benoa Bali | Full-Facility Rent 2M/Month',
                'meta_description' => 'Rent a fully furnished AC room at Kost Gandamayu Benoa, Bali from IDR 2M/month. En-suite bath, balcony, parking, 5 mins to Benoa Beach. Check units!',
                'is_for_sale_or_rent' => true,
                'property_type' => 'Rent',
                'price' => 2000000,
                'latitude' => -8.8111210,
                'longitude' => 115.1999660,
                'gallery' => [
                    ['path' => 'projects/kost-gandamayu/facade.webp', 'alt' => 'Front facade of Kost Gandamayu two-storey boarding house in Benoa, Bali'],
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
                    'Located near Jimbaran Beach and Udayana University in Kuta Selatan, Kost Bukit Hijau Jimbaran is an ongoing two-storey boarding house laid out as two parallel room blocks facing a bright central courtyard. Open walkways and an external concrete staircase connect both wings efficiently.',
                    'Our engineering sequence prioritised completing the reinforced concrete frame, brick infill, roof slab, and wet areas before moving into interior fit-out, keeping joinery and finishes protected from tropical rainfall. Timber doors, window frames, and large-format corridor tiles are now being installed across both floors.',
                    'A central circulation corridor and service court separate the two residential blocks so deliveries, routine maintenance, and tenant movement do not interfere with one another. Upstairs, a shared balcony looks out across the courtyard and pulls natural daylight into the centre of the plan.',
                    'Durable concrete floors, rendered walls, timber joinery, and powder-coated railings are paired with deep roof overhangs for natural cross ventilation. Final facade finishing, landscaping, and entrance gate works are in progress.',
                ]),
                'image' => 'projects/kost-bukit-hijau-jimbaran/main.jpg',
                'status' => 'Ongoing',
                'client' => 'Private Owner',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kost Bukit Hijau Jimbaran | Construction Project Bali',
                'meta_description' => 'Ongoing two-storey dual-block boarding house in Jimbaran, Bali by PT Sistem Jaya Abadi with concrete framing, central courtyard, and tiled walkways.',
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
                    'Delivered turnkey and now actively occupied in Benoa, Kuta Selatan, Kos D-Mundeh is a completed two-storey air-conditioned boarding house with a clean contemporary exterior. Its grey rendered facade and matte-black steel railings contrast with a gated entrance framed by paired Balinese statues and a neat paved forecourt.',
                    'Both floors align private rooms along open-air corridors so tenants benefit from natural ventilation alongside in-room air conditioning. Each unit includes a timber door, window, dedicated AC installation, and individual utility meter, with upper rooms stepping out onto a continuous planted balcony.',
                    'At ground level, a lightweight steel canopy shelters motorcycle parking away from the residential walkway. Grey interlocking pavers, perimeter planting, a solid boundary wall, and a steel entrance gate keep the frontage tidy, secure, and low-maintenance.',
                    'PT Sistem Jaya Abadi coordinated the entire turnkey delivery under one team, covering structural construction, architectural finishes, electrical and plumbing installations, and external landscaping ready for immediate rental operation.',
                ]),
                'image' => 'projects/kos-d-mundeh/main.jpg',
                'status' => 'Completed',
                'client' => 'Kos D-Mundeh',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kos D-Mundeh Benoa | Turnkey Boarding House in Bali',
                'meta_description' => 'Completed turnkey two-storey AC boarding house in Benoa, Bali by PT Sistem Jaya Abadi with gated forecourt, continuous balconies, and covered parking.',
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
                    'Shaped around an inviting U-plan courtyard in Benoa, Kuta Selatan, Kost Kedaung is an ongoing two-storey rental build that brings generous daylight and coastal durability together. Warm cream-and-peach render, pitched terracotta roofs, and full-height glass doors give the property a brighter residential feel than conventional boarding houses.',
                    'Ground-floor suites open directly onto the courtyard through wide glass sliding doors, while the upper storey wraps around a shaded corridor with black steel balustrades. Stone-clad columns, decorative roster screens, warm wall sconces, and a carved Balinese shrine at the entrance anchor the building in local character.',
                    'Inside, rooms are fitted out for comfortable long stays with large-format ceramic wall tiles, custom timber wardrobes, study desks, and compact kitchenettes. Wet areas and utility risers are grouped for straightforward maintenance, keeping resident walkways clear of the central garden court.',
                    'With the reinforced concrete frame, roofing, and glazing complete, site work is now focused on courtyard paving, tropical landscaping, and final finishes selected to withstand South Bali’s coastal air.',
                ]),
                'image' => 'projects/kost-kedaung/main.jpg',
                'status' => 'Ongoing',
                'client' => 'Private Owner',
                'year' => null,
                'building_area' => null,
                'land_area' => null,
                'execution_team' => 'SJA Engineering Team',
                'meta_title' => 'Kost Kedaung Benoa | U-Plan Boarding House Build Bali',
                'meta_description' => 'Ongoing two-storey U-shaped boarding house in Benoa, Bali by PT Sistem Jaya Abadi with full-height glazing, fitted timber rooms, kitchenettes, and roster walls.',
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
            if ($onlySlug !== null && $data['slug'] !== $onlySlug) {
                continue;
            }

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
