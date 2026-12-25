<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Order Notifications
    |--------------------------------------------------------------------------
    |
    | Addresses that receive internal notifications when a new order is
    | placed. Customer notifications always go to the email captured on the
    | order at checkout time.
    |
    */

    'notifications' => [
        'admin_email' => env('ORDER_ADMIN_EMAIL') ?: (env('ADMIN_EMAIL') ?: 'admin@migaycacao.com'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Proofs
    |--------------------------------------------------------------------------
    |
    | Payment proofs are stored on a private disk and served through an
    | authorized route for the order owner and the administrative team.
    |
    */

    'proofs' => [
        'disk' => env('ORDER_PROOFS_DISK', 'local'),
    ],

];
