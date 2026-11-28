<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// When the root .htaccess rewrites requests into /public, the URL keeps the
// project base path (e.g. /pl/fr) while SCRIPT_NAME points at /pl/public/index.php.
// Point SCRIPT_NAME at the project root so Laravel detects the correct base URL.
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$publicDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';

if (str_ends_with($publicDir, '/public') && ! str_starts_with($requestUri, $publicDir.'/') && $requestUri !== $publicDir) {
    $rootScript = substr($publicDir, 0, -strlen('/public')).'/index.php';
    $_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = $rootScript;
}

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
