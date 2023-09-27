<?php

return [
    'admin' => [
        'password' => env('ADMIN_PASSWORD', 'atv'),
        'allowed_radius' => env('ADMIN_ALLOWED_RADIUS_IN_METERS', 50),
    ],
];
