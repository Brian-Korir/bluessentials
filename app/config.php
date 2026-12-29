<?php
/**
 * Application configuration.
 * Values can be overridden with environment variables (useful on live hosting).
 */
return [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'bluessentials',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    ],

    // Set APP_DEBUG=0 in production. Debug mode shows detailed errors.
    'debug' => getenv('APP_DEBUG') !== '0',

    'timezone' => getenv('APP_TIMEZONE') ?: 'Africa/Nairobi',

    'uploads' => [
        'dir' => ROOT_PATH . '/public/uploads/products',
        'relative' => 'uploads/products',
        'max_bytes' => 3 * 1024 * 1024,
        'mimes' => [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ],
    ],
];
