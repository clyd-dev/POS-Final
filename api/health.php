<?php
/**
 * Deployment health check.
 *
 * Open https://<project>.vercel.app/api/health to see whether PHP, the app
 * files, the database connection, and the expected tables are available.
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

mysqli_report(MYSQLI_REPORT_OFF);

$root = dirname(__DIR__);
$checks = [];
$details = [];
$databaseName = getenv('DB_NAME') ?: 'db_pos';

$checks['php_version'] = PHP_VERSION;
$checks['php_supported'] = version_compare(PHP_VERSION, '7.4', '>=');
$checks['mysqli_extension'] = extension_loaded('mysqli');
$checks['fileinfo_extension'] = extension_loaded('fileinfo');
$checks['app_file'] = is_file($root . '/public/app.php');
$checks['core_file'] = is_file($root . '/core/App.php');

$envKeys = ['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASS', 'DB_SSL'];
foreach ($envKeys as $key) {
    $value = getenv($key);
    $checks['env_' . strtolower($key)] = $value !== false && $value !== '';
}

$checks['db_connection'] = false;
$checks['menu_image_columns'] = false;
$checks['sessions_columns'] = false;

foreach (['users', 'menu_items', 'orders', 'order_items', 'inventory', 'sales_summary', 'sessions'] as $table) {
    $checks['table_' . $table] = false;
}

if (!$checks['mysqli_extension']) {
    $details['db_error'] = 'The mysqli PHP extension is not loaded.';
} else {
    $host = getenv('DB_HOST') ?: 'localhost';
    $port = (int) (getenv('DB_PORT') ?: 3306);
    $name = getenv('DB_NAME') ?: 'db_pos';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';

    $connection = mysqli_init();

    if (!$connection) {
        $details['db_error'] = 'mysqli_init() failed.';
    } else {
        $sslDefault = stripos($host, 'tidbcloud.com') !== false ? '1' : '0';
        $ssl = filter_var(
            (string) (getenv('DB_SSL') !== false ? getenv('DB_SSL') : $sslDefault),
            FILTER_VALIDATE_BOOLEAN
        );

        $flags = 0;

        if ($ssl) {
            $ca = getenv('DB_SSL_CA') ?: $root . '/certs/isrgrootx1.pem';

            if (is_file($ca)) {
                mysqli_ssl_set($connection, null, null, $ca, null, null);
            }

            $flags |= MYSQLI_CLIENT_SSL;

            $verify = getenv('DB_SSL_VERIFY');
            $verify = $verify === false
                ? true
                : filter_var((string) $verify, FILTER_VALIDATE_BOOLEAN);

            if (!$verify && defined('MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT')) {
                $flags |= MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT;
            }
        }

        mysqli_options($connection, MYSQLI_OPT_CONNECT_TIMEOUT, (int) (getenv('DB_CONNECT_TIMEOUT') ?: 10));

        try {
            $connected = @mysqli_real_connect($connection, $host, $user, $pass, $name, $port, null, $flags);
        } catch (Throwable $e) {
            $connected = false;
            $details['db_error'] = $e->getMessage();
        }

        $checks['db_connection'] = (bool) $connected;

        if (!$connected) {
            if (!isset($details['db_error'])) {
                $details['db_error'] = mysqli_connect_error();
            }
        } else {
            $details['database'] = $databaseName;

            try {
                $tables = [];
                $result = @mysqli_query($connection, 'SHOW TABLES');

                if ($result) {
                    while ($row = mysqli_fetch_array($result)) {
                        $tables[] = $row[0];
                    }
                }

                foreach (['users', 'menu_items', 'orders', 'order_items', 'inventory', 'sales_summary', 'sessions'] as $table) {
                    $checks['table_' . $table] = in_array($table, $tables, true);
                }

                $menuColumns = [];
                $result = @mysqli_query($connection, 'SHOW COLUMNS FROM menu_items');

                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $menuColumns[] = $row['Field'];
                    }
                }

                $checks['menu_image_columns'] = in_array('image_mime', $menuColumns, true)
                    && in_array('image_data', $menuColumns, true);

                $sessionColumns = [];
                $result = @mysqli_query($connection, 'SHOW COLUMNS FROM sessions');

                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $sessionColumns[] = $row['Field'];
                    }
                }

                $checks['sessions_columns'] = in_array('id', $sessionColumns, true)
                    && in_array('data', $sessionColumns, true)
                    && in_array('last_activity', $sessionColumns, true);

                $checks['admin_user_exists'] = false;
                $checks['admin_user_active'] = false;
                $checks['menu_items_seeded'] = false;

                $result = @mysqli_query($connection, "SELECT COUNT(*) AS c FROM users WHERE username = 'admin'");

                if ($result) {
                    $row = mysqli_fetch_assoc($result);
                    $checks['admin_user_exists'] = ((int) $row['c']) > 0;
                }

                $result = @mysqli_query($connection, "SELECT COUNT(*) AS c FROM users WHERE username = 'admin' AND status = 'Active'");

                if ($result) {
                    $row = mysqli_fetch_assoc($result);
                    $checks['admin_user_active'] = ((int) $row['c']) > 0;
                }

                $result = @mysqli_query($connection, 'SELECT COUNT(*) AS c FROM menu_items');

                if ($result) {
                    $row = mysqli_fetch_assoc($result);
                    $checks['menu_items_seeded'] = ((int) $row['c']) > 0;
                }
            } catch (Throwable $e) {
                $details['db_error'] = $e->getMessage();
            }
        }
    }
}

$critical = [
    'php_supported',
    'mysqli_extension',
    'app_file',
    'core_file',
    'db_connection',
    'table_users',
    'table_menu_items',
    'table_orders',
    'table_order_items',
    'table_inventory',
    'table_sales_summary',
    'table_sessions',
    'menu_image_columns',
    'sessions_columns',
    'admin_user_exists',
    'admin_user_active',
];

$ok = true;

foreach ($critical as $key) {
    if (empty($checks[$key])) {
        $ok = false;
        break;
    }
}

$missingTables = [];

foreach (['users', 'menu_items', 'orders', 'order_items', 'inventory', 'sales_summary', 'sessions'] as $table) {
    if (empty($checks['table_' . $table])) {
        $missingTables[] = $table;
    }
}

if ($missingTables) {
    $details['missing_tables'] = $missingTables;
}

if ($ok) {
    $hint = 'The app is ready. Open /auth/login and sign in with admin / admin123.';
} elseif (empty($checks['db_connection'])) {
    $hint = 'The database connection failed. Check DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS, and DB_SSL in Vercel.';
} elseif ($missingTables) {
    $hint = 'Import database.sql into the "' . $databaseName . '" database, then reload this page. The schema must be imported into the same DB_NAME the app uses.';
} elseif (empty($checks['admin_user_exists']) || empty($checks['admin_user_active'])) {
    $hint = 'The tables exist but the default admin user is missing or inactive. Import the seed section of database.sql.';
} elseif (empty($checks['menu_image_columns'])) {
    $hint = 'The menu_items table is missing image_mime/image_data. Re-import database.sql or run the ALTER TABLE statement from the README.';
} elseif (empty($checks['sessions_columns'])) {
    $hint = 'The sessions table has the wrong columns. Re-import database.sql.';
} else {
    $hint = 'One or more checks failed. See the false values above.';
}

http_response_code($ok ? 200 : 503);

echo json_encode([
    'ok' => $ok,
    'checks' => $checks,
    'details' => $details,
    'hint' => $hint,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
