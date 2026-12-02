<?php

return [
    'order_admin_email' => env('ORDER_ADMIN_EMAIL'),
    'countries' => ['US', 'FR', 'DE', 'GB', 'CA', 'ML'],

    'shipping_methods' => [
        'standard' => ['days_min' => 5, 'days_max' => 12],
        'express' => ['days_min' => 2, 'days_max' => 5],
    ],

    'payment_methods' => ['card', 'bank_transfer', 'wallet'],

    'company' => [
        'legal_name' => env('COMPANY_NAME', 'Timbuktu Farming SARL'),
        'brand' => 'Timbuktu Farming',
        'address_line1' => env('COMPANY_ADDRESS', 'Rue 345, port 110'),
        'address_line2' => env('COMPANY_ADDRESS2', 'Yirimadjo-Est, Bamako, Mali'),
        'country' => 'Mali',
        'email' => env('COMPANY_EMAIL', 'export@timbuktu-farming.test'),
        'phone' => env('COMPANY_PHONE', '+223 00 00 00 00'),
        'tax_id' => env('COMPANY_TAX_ID', 'NIF-000000000'),
        'origin_country' => 'Mali',
        'incoterm' => 'FOB',
        'incoterm_place' => 'Bamako, Mali',
        'shipping_port' => 'Port de Dakar',
        'destination_port' => 'Selon destination client',
        'transport_mode' => 'Maritime / Aérien',
        'default_hs_code' => '0709.99',
    ],
];
