<?php
/**
 * Vercel / serverless entry point.
 *
 * Every non-static request is rewritten here by vercel.json. The application
 * front controller lives in public/app.php, which is also the local entry
 * point (via public/.htaccess and DirectoryIndex).
 */

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($requestPath === '/__diag') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');

    $root = dirname(__DIR__);

    echo json_encode([
        'php' => PHP_VERSION,
        'cwd' => getcwd(),
        'dir' => __DIR__,
        'root' => $root,
        'extensions' => [
            'mysqli' => extension_loaded('mysqli'),
            'pdo' => extension_loaded('pdo'),
            'pdo_mysql' => extension_loaded('pdo_mysql'),
            'fileinfo' => extension_loaded('fileinfo'),
            'session' => extension_loaded('session'),
        ],
        'files' => [
            'public_app' => is_file($root . '/public/app.php'),
            'config' => is_file($root . '/config/database.php'),
            'core_app' => is_file($root . '/core/App.php'),
            'database_sql' => is_file($root . '/database.sql'),
        ],
        'env' => [
            'DB_HOST' => getenv('DB_HOST') !== false,
            'DB_PORT' => getenv('DB_PORT') !== false,
            'DB_NAME' => getenv('DB_NAME') !== false,
            'DB_USER' => getenv('DB_USER') !== false,
            'DB_PASS' => getenv('DB_PASS') !== false && getenv('DB_PASS') !== '',
            'DB_SSL' => getenv('DB_SSL') !== false,
            'VERCEL' => getenv('VERCEL') !== false,
        ],
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

    exit;
}

if ($requestPath === '/health' || $requestPath === '/api/health' || $requestPath === '/api/health.php') {
    require __DIR__ . '/health.php';
    exit;
}

// The application is mounted at the domain root on Vercel.
define('APP_BASE_PATH', '');

require __DIR__ . '/../public/app.php';
