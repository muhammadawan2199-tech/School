<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode (used by the updater).
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Composer dependencies must be installed before the app can boot.
if (! file_exists(__DIR__.'/../vendor/autoload.php')) {
    http_response_code(500);
    echo '<h1>Dependencies missing</h1>';
    echo '<p>Run <code>composer install --no-dev --optimize-autoloader</code> in the project root, then reload this page.</p>';
    exit;
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
