<?php

return [

    /*
    |--------------------------------------------------------------------------
    | BCV Exchange Rate
    |--------------------------------------------------------------------------
    |
    | Products are priced in USD and displayed in bolivars using the official
    | rate published by the Banco Central de Venezuela (BCV). The rate is
    | cached to avoid hitting the BCV website on every request.
    |
    */

    'enabled' => env('BCV_ENABLED', true),

    'url' => env('BCV_URL', 'https://bcv.org.ve/'),

    'verify_ssl' => env('BCV_VERIFY_SSL', false),

    'cache_ttl' => (int) env('BCV_CACHE_TTL', 3600),

    'stale_ttl' => (int) env('BCV_STALE_TTL', 604800),

    'retry_after' => (int) env('BCV_RETRY_AFTER', 300),

];
