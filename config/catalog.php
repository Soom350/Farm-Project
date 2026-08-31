<?php

return [
    'categories' => [
        [
            'id' => 'fresh-produce',
            'name' => 'Produits frais',
            'parent_id' => null,
            'slug' => 'fresh-produce',
            'description' => 'Fruits et legumes de saison.',
        ],
        [
            'id' => 'grains',
            'name' => 'Cereales',
            'parent_id' => null,
            'slug' => 'grains',
            'description' => 'Cereales et produits secs.',
        ],
        [
            'id' => 'okra',
            'name' => 'Gombo',
            'parent_id' => 'fresh-produce',
            'slug' => 'okra',
            'description' => 'Gombo premium frais.',
        ],
    ],

    'availabilities' => [
        'in_stock',
        'out_of_stock',
        'backorder',
        'preorder',
        'discontinued',
    ],

    'statuses' => [
        'active',
        'inactive',
    ],
];
