<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Vercel invokes this file at /api/index.php, which would otherwise make
// Symfony strip the "/api" base path from incoming /api/* requests.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__).'/public/index.php';

// Vercel's serverless filesystem is read-only outside /tmp.
$vercelStorage = '/tmp/storage';
$vercelDirectories = [
    $vercelStorage.'/app/private',
    $vercelStorage.'/app/public',
    $vercelStorage.'/framework/cache/data',
    $vercelStorage.'/framework/sessions',
    $vercelStorage.'/framework/views',
    $vercelStorage.'/logs',
    '/tmp/bootstrap/cache',
];

foreach ($vercelDirectories as $directory) {
    if (! is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and redirect writable storage to /tmp on Vercel...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->useStoragePath($vercelStorage);

$app->handleRequest(Request::capture());
