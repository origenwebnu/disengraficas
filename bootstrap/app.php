<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            \App\Support\SitePageRoutes::register();
        },
    )
    ->withCommands([
        \App\Console\Commands\ImportLegacyCommand::class,
        \App\Console\Commands\ImportSitePagesCommand::class,
        \App\Console\Commands\ImportNewsCommand::class,
        \App\Console\Commands\SyncCatalogImagesCommand::class,
        \App\Console\Commands\ExportWooCommerceCommand::class,
        \App\Console\Commands\RewriteProductImageUrlsCommand::class,
    ])
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminAuth::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();