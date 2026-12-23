<?php

$defaultOrigins = [
    'http://localhost:5173',
    'http://127.0.0.1:5173',
    'http://localhost:3000',
    'http://127.0.0.1:3000',
];

$envOrigins = array_map(
    'trim',
    explode(',', (string) env('CORS_ALLOWED_ORIGINS', ''))
);

$allowedOrigins = array_values(array_unique(array_filter([
    ...$defaultOrigins,
    env('FRONTEND_URL'),
    ...$envOrigins,
])));

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Mengizinkan request lintas origin dari frontend NitipDong (Vue.js 3 / Vite
    | di localhost:5173 atau localhost:3000) menuju RESTful API Laravel dan file
    | publik storage. Dapat diperluas melalui env FRONTEND_URL atau
    | CORS_ALLOWED_ORIGINS (dipisahkan koma).
    |
    */

    'paths' => ['api/*', 'storage/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => $allowedOrigins,

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
