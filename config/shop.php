<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Shop settings for Eshal's Collection
    |--------------------------------------------------------------------------
    |
    | The WhatsApp link below is the existing public group link that was
    | already used in the old footer. Replace it with a direct wa.me link
    | (for example https://wa.me/923001234567) whenever the shop wants
    | one-to-one orders with prefilled messages.
    |
    */

    'brand' => "Eshal's Collection",
    'tagline' => 'Beautiful dresses for girls, women and gents',
    'whatsapp_link' => 'https://chat.whatsapp.com/FRGhU3hJd4a7c6x4znIUpT?mode=wwt',
    'copyright_year' => 2025,

    /*
    |--------------------------------------------------------------------------
    | Super admin account
    |--------------------------------------------------------------------------
    |
    | The super admin is created by SuperAdminSeeder from these values.
    | Keep the real email and password only in the local .env file —
    | never commit them to the repository.
    |
    */

    'super_admin' => [
        'name' => env('SUPER_ADMIN_NAME', 'Super Admin'),
        'email' => env('SUPER_ADMIN_EMAIL'),
        'password' => env('SUPER_ADMIN_PASSWORD'),
    ],
];
