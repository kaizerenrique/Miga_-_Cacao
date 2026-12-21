<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Initial Administrator Account
    |--------------------------------------------------------------------------
    |
    | These values are used by the AdminAccessSeeder to create the first
    | administrator account during the initial deployment of the platform.
    |
    */

    'user' => [
        'name' => env('ADMIN_NAME') ?: 'Administrador',
        'email' => env('ADMIN_EMAIL') ?: 'admin@migaycacao.com',
        'password' => env('ADMIN_PASSWORD') ?: 'MigaCacao2026!',
    ],

];
