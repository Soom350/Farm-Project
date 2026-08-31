<?php
declare(strict_types=1);

/** @return array<string, mixed> */
function pdf_company_config(): array
{
    return [
        'legal_name' => app_env('COMPANY_NAME', 'Timbuktu Farming SARL') ?? 'Timbuktu Farming SARL',
        'brand' => 'Timbuktu Farming',
        'address_line1' => app_env('COMPANY_ADDRESS', 'Zone industrielle, Bamako') ?? 'Zone industrielle, Bamako',
        'address_line2' => app_env('COMPANY_ADDRESS2', 'Mali') ?? 'Mali',
        'country' => 'Mali',
        'country_code' => 'ML',
        'email' => app_env('COMPANY_EMAIL', 'export@timbuktu-farming.test') ?? 'export@timbuktu-farming.test',
        'phone' => app_env('COMPANY_PHONE', '+223 00 00 00 00') ?? '+223 00 00 00 00',
        'tax_id' => app_env('COMPANY_TAX_ID', 'NIF-000000000') ?? 'NIF-000000000',
        'origin_country' => 'Mali',
        'origin_country_en' => 'Mali',
        'incoterm' => 'FOB',
        'incoterm_place' => 'Bamako, Mali',
        'shipping_port' => 'Port de Dakar',
        'destination_port' => 'Selon destination client',
        'transport_mode' => 'Maritime / Aérien',
        'default_hs_code' => '0709.99',
        'storage_instructions' => 'Conserver au sec, a l abri du soleil, entre 5 C et 25 C.',
        'handling_instructions' => 'Manutention delicate. Ne pas empiler plus de 5 cartons.',
    ];
}
