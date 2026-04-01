<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // 🛡️ FIX: Restrict CORS ke domain yang diizinkan saja
    // Tambahkan domain production di sini (misal: 'https://mountrack.com')
    'allowed_origins' => [
        env('APP_URL', 'http://localhost'),
        'http://localhost:3000',  // Frontend dev
        'http://localhost:8000',  // Laravel dev
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 86400, // 🛡️ FIX: Cache preflight 24 jam (sebelumnya 0)

    'supports_credentials' => false,

];
