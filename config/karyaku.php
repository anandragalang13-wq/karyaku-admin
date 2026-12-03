<?php

return [
    'supabase' => [
        'url' => env('SUPABASE_URL'),
        // Kunci service_role: HANYA di server (.env), jangan pernah ke frontend / Git.
        'service_key' => env('SUPABASE_SERVICE_ROLE_KEY'),
    ],

    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'per_page' => 15,
];
