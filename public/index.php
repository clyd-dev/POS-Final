<?php
// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base path
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', 'http://localhost/POS-Final/public');

/** Resolve a menu/item image value to a usable URL. */
function img_url($image) {
    $image = trim((string)$image);

    if ($image === '') {
        return 'https://via.placeholder.com/150x150?text=No+Image';
    }

    if (preg_match('#^https?://#i', $image)) {
        return $image;
    }

    if (strpos($image, '/') !== false) {
        return BASE_URL . '/' . ltrim($image, '/');
    }

    return BASE_URL . '/assets/feane/images/' . rawurlencode($image);
}

// Autoload core files
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/Model.php';
require_once BASE_PATH . '/core/App.php';

// Start application
$app = new App();
?>