<?php

return [

    // Path yang boleh diakses lintas-origin (frontend di port berbeda).
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // Development: '*'. Produksi: hanya domain sendiri (APP_URL), kecuali diisi CORS_ALLOWED_ORIGINS
    // (dipisah koma). Frontend satu domain dengan API tetap bisa mengakses tanpa CORS.
    'allowed_origins' => array_values(array_filter(array_map('trim', explode(',', (string) env(
        'CORS_ALLOWED_ORIGINS',
        env('APP_ENV') === 'production' ? env('APP_URL', '') : '*'
    ))))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];
