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

    'paths' => [
        'auth/*',
        'oauth/*',
        'api/*',
        'sanctum/csrf-cookie'
    ],

    'allowed_methods' => [
        'POST',
        'GET',
        'OPTIONS',
        'PUT',
        'PATCH',
        'DELETE',
    ],

    'allowed_origins' => [
        'http://localhost:8080',
        'http://localhost:8081',
        'http://localhost:9200',
        'https://app.balancecloud.app',
        'https://app.balancecloud.local',
        'http://b.test',
        'http://balance.test',
        'ionic://balancecloud',
        'https://balancecloud',
        'ionic://',
        'http://10.0.0.*:8080',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => [
        'Content-Type',
        'X-Auth-Token',
        'Origin',
        'Authorization',
    ],

    'exposed_headers' => [
        'Cache-Control',
        'Content-Language',
        'Content-Type',
        'Expires',
        'Last-Modified',
        'Pragma',
        'x-earliest-transaction',
        'x-latest-transaction',
    ],

    'max_age' => 0,

    'supports_credentials' => false,

];
