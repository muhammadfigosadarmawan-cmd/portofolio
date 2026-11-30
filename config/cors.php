<?php

return [

    // Path yang boleh diakses lintas-origin (frontend di port berbeda).
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // Development: '*'. Production: isi domain frontend lewat .env, contoh
    //   CORS_ALLOWED_ORIGINS=https://portofolio-anda.com,http://localhost:5173
    'allowed_origins' => array_map('trim', explode(',', env('CORS_ALLOWED_ORIGINS', '*'))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];
