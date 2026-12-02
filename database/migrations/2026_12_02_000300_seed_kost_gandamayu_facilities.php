<?php

use App\Models\Project;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $project = Project::where('slug', 'kost-gandamayu')->first();

        if (! $project) {
            return;
        }

        $project->update([
            'has_facilities' => true,
            'facilities' => [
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
                    'icon' => 'bed',
                    'label' => [
                        'en' => 'Bed & wardrobe',
                        'id' => 'Kasur & lemari',
                        'es' => 'Cama y armario',
                        'ru' => 'Кровать и шкаф',
                    ],
                ],
                [
                    'icon' => 'shower',
                    'label' => [
                        'en' => 'Private bathroom',
                        'id' => 'Kamar mandi dalam',
                        'es' => 'Baño privado',
                        'ru' => 'Собственная ванная',
                    ],
                ],
                [
                    'icon' => 'bolt',
                    'label' => [
                        'en' => 'Individual electricity meter',
                        'id' => 'Meteran listrik mandiri',
                        'es' => 'Contador eléctrico individual',
                        'ru' => 'Индивидуальный счётчик',
                    ],
                ],
                [
                    'icon' => 'door_front',
                    'label' => [
                        'en' => 'Timber doors & windows',
                        'id' => 'Pintu & jendela kayu',
                        'es' => 'Puertas y ventanas de madera',
                        'ru' => 'Деревянные двери и окна',
                    ],
                ],
                [
                    'icon' => 'balcony',
                    'label' => [
                        'en' => 'Balcony & corridors',
                        'id' => 'Balkon & koridor',
                        'es' => 'Balcón y pasillos',
                        'ru' => 'Балкон и коридоры',
                    ],
                ],
                [
                    'icon' => 'fence',
                    'label' => [
                        'en' => 'Courtyard, wall & gate',
                        'id' => 'Halaman, tembok & gerbang',
                        'es' => 'Patio, muro y portón',
                        'ru' => 'Двор, стена и ворота',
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
            ],
        ]);
    }

    public function down(): void
    {
        Project::where('slug', 'kost-gandamayu')->update([
            'has_facilities' => false,
            'facilities' => null,
        ]);
    }
};
