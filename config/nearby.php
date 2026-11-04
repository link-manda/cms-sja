<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Nearby facility categories
    |--------------------------------------------------------------------------
    |
    | Category keys are stored in project_nearby_places.category. Labels and
    | Material Symbols icons are presentation concerns, so they live here
    | instead of in a database table.
    |
    */

    'categories' => [
        'beach' => [
            'label' => 'Beach',
            'icon' => 'beach_access',
        ],
        'education' => [
            'label' => 'Education',
            'icon' => 'school',
        ],
        'healthcare' => [
            'label' => 'Healthcare',
            'icon' => 'local_hospital',
        ],
        'shopping' => [
            'label' => 'Shopping',
            'icon' => 'shopping_bag',
        ],
        'dining' => [
            'label' => 'Dining',
            'icon' => 'restaurant',
        ],
        'transport' => [
            'label' => 'Transport',
            'icon' => 'flight',
        ],
        'recreation' => [
            'label' => 'Recreation',
            'icon' => 'park',
        ],
        'other' => [
            'label' => 'Other',
            'icon' => 'place',
        ],
    ],
];
