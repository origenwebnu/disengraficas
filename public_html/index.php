<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$core = getenv('LARAVEL_ROOT') ?: dirname(__DIR__).'/repositories/disengraficas';

if (file_exists($maintenance = $core.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $core.'/vendor/autoload.php';

(require_once $core.'/bootstrap/app.php')
    ->handleRequest(Request::capture());