<?php
return [
    'name' => defined('APP_TITLE') ? APP_TITLE : 'Punch List Manager',
    'timezone' => defined('APP_TIMEZONE') ? APP_TIMEZONE : 'UTC',
    'base_url' => defined('BASE_URL') ? BASE_URL : '',
    'session' => [
        'name' => defined('SESSION_NAME') ? SESSION_NAME : 'app_session',
    ],
    'view' => [
        'path' => __DIR__ . '/../app/Views',
        'layout' => 'layouts/app',
    ],
    'pwa' => [
        'manifest' => '/manifest.webmanifest',
        'service_worker' => '/service-worker.js',
        'cache_name' => 'punchlist-app-v1',
    ],
];
