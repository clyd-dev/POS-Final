<?php
/**
 * Vercel / serverless entry point.
 *
 * Every non-static request is rewritten here by vercel.json. The application
 * front controller lives in public/app.php, which is also the local entry
 * point (via public/.htaccess and DirectoryIndex).
 */

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($requestPath === '/health' || $requestPath === '/api/health' || $requestPath === '/api/health.php') {
    require __DIR__ . '/health.php';
    exit;
}

// The application is mounted at the domain root on Vercel.
define('APP_BASE_PATH', '');

require __DIR__ . '/../public/app.php';
