<?php

return [
    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
    ],

    'mux' => [
        'api_key' => env('MUX_API_KEY'),
        'api_secret' => env('MUX_API_SECRET'),
    ],

    'pusher' => [
        'app_id' => env('PUSHER_APP_ID'),
        'key' => env('PUSHER_KEY'),
        'secret' => env('PUSHER_SECRET'),
        'cluster' => env('PUSHER_CLUSTER'),
    ],
];