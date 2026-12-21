<?php

use Monolog\Handler\StreamHandler;

return [
    'default' => env('LOG_CHANNEL', 'stack'),
    'channels' => [
        'stack' => [
            'driver' => 'stack',
            'channels' => ['single'],
        ],
        'single' => [
            'driver' => 'monolog',
            'handler' => StreamHandler::class,
            'level' => 'debug',
            'with' => ['stream' => storage_path('logs/laravel.log')],
        ],
    ],
];