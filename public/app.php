<?php
/**
 * Front controller.
 *
 * Works both on Apache/XAMPP and as a Vercel PHP function (through api/index.php).
 */

define('BASE_PATH', dirname(__DIR__));

// Debug output: on locally, off on Vercel unless explicitly enabled.
$debugEnv = getenv('APP_DEBUG');
$debug = $debugEnv === false
    ? !getenv('VERCEL')
    : filter_var($debugEnv, FILTER_VALIDATE_BOOLEAN);

error_reporting(E_ALL);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');

/**
 * URL path where the application is mounted.
 *
 * XAMPP:  /POS-Final/public
 * Vercel: "" (the api/index.php entry point defines it explicitly)
 */
if (!defined('APP_BASE_PATH')) {
    $envBasePath = getenv('APP_BASE_PATH');

    if ($envBasePath !== false) {
        $basePath = rtrim($envBasePath, '/');
    } else {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $basePath = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');

        // Rewritten serverless requests run through /api/index.php.
        if ($basePath === '/api') {
            $basePath = '';
        }
    }

    define('APP_BASE_PATH', $basePath);
}

/**
 * Absolute base URL used in links, redirects and assets.
 * Set APP_URL to override (useful for custom domains / previews).
 */
$appUrl = getenv('APP_URL');

if ($appUrl) {
    $baseUrl = rtrim($appUrl, '/');
} else {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $baseUrl = ($isHttps ? 'https' : 'http') . '://' . $host . APP_BASE_PATH;
}

define('BASE_URL', $baseUrl);

/**
 * Resolve a legacy/static image value to a URL.
 */
function img_url($image) {
    $image = trim((string) $image);

    if ($image === '') {
        return 'https://via.placeholder.com/150x150?text=No+Image';
    }

    if (preg_match('#^(https?:)?//#i', $image) || strpos($image, 'data:') === 0) {
        return $image;
    }

    if (strpos($image, '/') !== false) {
        return BASE_URL . '/' . ltrim($image, '/');
    }

    return BASE_URL . '/assets/feane/images/' . rawurlencode($image);
}

/**
 * Resolve a menu item's image, preferring database-stored images
 * (required on Vercel, where the filesystem is read-only).
 */
function item_image_url($item) {
    if (is_array($item)) {
        if (!empty($item['has_image']) && !empty($item['menu_id'])) {
            return BASE_URL . '/media/menu/' . (int) $item['menu_id'];
        }

        return img_url($item['image'] ?? '');
    }

    return img_url($item);
}

// Autoload core files
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/core/SessionHandler.php';
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/Model.php';
require_once BASE_PATH . '/core/App.php';

// Start application
$app = new App();
