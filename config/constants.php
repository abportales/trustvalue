<?php

return [
    'admin' => [
        'password' => env('ADMIN_PASSWORD', 'atv'),
        'allowed_radius' => env('ADMIN_ALLOWED_RADIUS_IN_METERS', 50),
    ],
    'enviroment' => [
        'status' => env('APP_ENV', 'local'),
    ],
    'broadcast' => [
        'active' => env('BROADCAST_ACTIVE', false),
    ],
];
