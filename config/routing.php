<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Routing Provider
    |--------------------------------------------------------------------------
    */

    'enabled' => env('ROUTING_ENABLED', false),

    'provider' => env('ROUTING_PROVIDER', 'ors'),

    // External routing requires explicit administrative approval.
    'external_requests_enabled' => env(
        'ROUTING_EXTERNAL_REQUESTS_ENABLED',
        false
    ),

    'limits' => [

        'user_per_minute' => 5,

        'user_per_hour' => 30,

        'global_per_day' => 100,

        'quota_prefix' => 'datin:routing:quota:v1',

        'lock_seconds' => 15,

        'lock_wait_seconds' => 3,

    ],

    'cache' => [

        'enabled' => env('ROUTING_CACHE_ENABLED', false),

        'ttl' => (int) env('ROUTING_CACHE_TTL', 86400),

        'prefix' => 'datin:routing:v1',

        'lock_seconds' => 60,

        'lock_wait_seconds' => 5,

    ],

    'ors' => [

        'base_url' => 'https://api.heigit.org/openrouteservice/v2/directions',

        'api_key' => env('ORS_API_KEY'),

        'profile' => 'driving-car',

        'connect_timeout' => 10,

        'timeout' => 30,

    ],

];