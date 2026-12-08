<?php
/**
 * Vercel / serverless entry point.
 *
 * Every non-static request is rewritten here by vercel.json. The application
 * front controller lives in public/app.php, which is also the local entry
 * point (via public/.htaccess and DirectoryIndex).
 */

// The application is mounted at the domain root on Vercel.
define('APP_BASE_PATH', '');

require __DIR__ . '/../public/app.php';
