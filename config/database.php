<?php
/**
 * Database configuration.
 *
 * Works with a local MySQL/MariaDB server (XAMPP) and with TiDB Cloud.
 * Configure through environment variables:
 *
 *   DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS
 *   DB_SSL=true|false          (auto-enabled for *.tidbcloud.com hosts)
 *   DB_SSL_CA=/path/to/ca.pem  (defaults to certs/isrgrootx1.pem)
 *   DB_SSL_VERIFY=true|false
 *   DB_CONNECT_TIMEOUT=10
 *
 * The TIDB_* names are accepted as aliases for convenience.
 */

if (!function_exists('envv')) {
    function envv($key, $default = null) {
        $value = getenv($key);

        if ($value === false || $value === '') {
            return $default;
        }

        return $value;
    }
}

class Database {
    private $host;
    private $port;
    private $db_name;
    private $username;
    private $password;
    private $conn;
    private static $shared = null;
    private static $schemaEnsured = false;

    public function __construct() {
        $this->host = envv('DB_HOST', envv('TIDB_HOST', 'localhost'));
        $this->port = (int)envv('DB_PORT', envv('TIDB_PORT', '3306'));
        $this->db_name = envv('DB_NAME', envv('TIDB_DB_NAME', 'db_pos'));
        $this->username = envv('DB_USER', envv('TIDB_USER', 'root'));
        $this->password = envv('DB_PASS', envv('TIDB_PASSWORD', ''));
    }

    /**
     * One shared connection per PHP request. Serverless platforms open a
     * fresh process per request, so this keeps connection counts low.
     */
    public static function connection() {
        if (self::$shared instanceof mysqli) {
            return self::$shared;
        }

        $database = new self();
        self::$shared = $database->createConnection();

        return self::$shared;
    }

    public function connect() {
        return self::connection();
    }

    private function createConnection() {
        // PHP 8.1+ makes mysqli throw exceptions by default. The existing
        // code expects boolean failures, so keep the classic warning mode and
        // handle errors explicitly.
        mysqli_report(MYSQLI_REPORT_OFF);

        $conn = mysqli_init();

        if (!$conn) {
            die('Database connection failed: mysqli_init() failed.');
        }

        $ssl = filter_var(
            (string) envv('DB_SSL', stripos($this->host, 'tidbcloud.com') !== false ? '1' : '0'),
            FILTER_VALIDATE_BOOLEAN
        );

        $flags = 0;

        if ($ssl) {
            $ca = envv('DB_SSL_CA');

            if (!$ca && defined('BASE_PATH')) {
                $candidate = BASE_PATH . '/certs/isrgrootx1.pem';

                if (is_file($candidate)) {
                    $ca = $candidate;
                }
            }

            if ($ca && !is_file($ca)) {
                error_log('Database SSL CA file not found: ' . $ca);
                $ca = null;
            }

            mysqli_ssl_set($conn, null, null, $ca, null, null);
            $flags |= MYSQLI_CLIENT_SSL;

            $verify = filter_var((string) envv('DB_SSL_VERIFY', '1'), FILTER_VALIDATE_BOOLEAN);

            if (!$verify && defined('MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT')) {
                $flags |= MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT;
            }
        }

        mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, (int) envv('DB_CONNECT_TIMEOUT', '10'));

        $connected = @mysqli_real_connect(
            $conn,
            $this->host,
            $this->username,
            $this->password,
            $this->db_name,
            $this->port,
            null,
            $flags
        );

        if (!$connected) {
            $error = mysqli_connect_error() ?: 'unknown error';
            error_log('Database Connection Error: ' . $error);

            if (filter_var((string) envv('APP_DEBUG', '0'), FILTER_VALIDATE_BOOLEAN)) {
                die('Database connection failed: ' . htmlspecialchars($error));
            }

            die('Database connection failed. Please try again later.');
        }

        mysqli_set_charset($conn, 'utf8mb4');

        $this->ensureSchema($conn);

        return $conn;
    }

    /**
     * Create the tables/columns that were added after the original schema.
     *
     * This keeps an existing TiDB database working when the deployed code is
     * newer than the imported schema. It runs once per PHP process (cold
     * start) and only on Vercel, where there is no persistent disk.
     */
    private function ensureSchema($conn) {
        if (self::$schemaEnsured) {
            return;
        }

        self::$schemaEnsured = true;

        if (!getenv('VERCEL')) {
            return;
        }

        $sessionsSql = "CREATE TABLE IF NOT EXISTS sessions (
            id VARCHAR(128) NOT NULL PRIMARY KEY,
            data MEDIUMBLOB NOT NULL,
            last_activity INT NOT NULL,
            INDEX idx_last_activity (last_activity)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

        if (!@mysqli_query($conn, $sessionsSql)) {
            error_log('Schema check (sessions): ' . mysqli_error($conn));
        }

        $result = @mysqli_query($conn, "SHOW COLUMNS FROM menu_items LIKE 'image_data'");

        if ($result === false) {
            // menu_items is missing too; the full schema must be imported.
            return;
        }

        if (mysqli_num_rows($result) === 0) {
            $alterSql = 'ALTER TABLE menu_items
                ADD COLUMN image_mime VARCHAR(50) NULL,
                ADD COLUMN image_data MEDIUMBLOB NULL';

            if (!@mysqli_query($conn, $alterSql)) {
                error_log('Schema check (menu images): ' . mysqli_error($conn));
            }
        }
    }

    public function close() {
        // The shared connection is closed automatically at the end of the request.
    }
}
