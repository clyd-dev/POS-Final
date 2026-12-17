<?php
class App {
    protected $controller = 'DashboardController';
    protected $method = 'index';
    protected $params = [];

    // Controllers that can be reached without a staff session.
    protected $publicControllers = ['auth', 'customer', 'media', 'home'];
    
    public function __construct() {
        $url = $this->parseUrl();

        // The landing page is static marketing content and does not need a
        // database-backed session. Skipping session startup for anonymous
        // visitors lets the landing page render even if the database is down.
        $isLanding = empty($url) || $url === ['home'];
        $hasSessionCookie = isset($_COOKIE['POS_SESSION']);

        if (!$isLanding || $hasSessionCookie) {
            $this->startSession();
        }

        // Guests visiting the site root see the public landing page; signed-in
        // staff are sent to the canonical dashboard URL.
        if (empty($url)) {
            if (!isset($_SESSION['user_id'])) {
                $url = ['home'];
            } else {
                header('Location: ' . BASE_URL . '/dashboard');
                exit();
            }
        }
        
        // Redirect guests to the login page unless the route is public.
        $isPublic = isset($url[0]) && in_array($url[0], $this->publicControllers, true);

        if (!isset($_SESSION['user_id']) && !$isPublic) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }
        
        // Controller
        if (isset($url[0]) && file_exists(BASE_PATH . '/controllers/' . ucfirst($url[0]) . 'Controller.php')) {
            $this->controller = ucfirst($url[0]) . 'Controller';
            unset($url[0]);
        }
        
        require_once BASE_PATH . '/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;
        
        // Method
        if (isset($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }
        
        // Parameters
        $this->params = $url ? array_values($url) : [];
        
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function startSession() {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (!headers_sent()) {
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

            session_name('POS_SESSION');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'secure' => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        try {
            $handler = new DbSessionHandler(Database::connection());
            session_set_save_handler($handler, true);
        } catch (Throwable $e) {
            error_log('Session handler error: ' . $e->getMessage());
        }

        session_start();
    }
    
    public function parseUrl() {
        if (isset($_GET['url'])) {
            $url = trim((string) $_GET['url'], '/');

            return $url === '' ? [] : explode('/', filter_var($url, FILTER_SANITIZE_URL));
        }

        // Serverless / pretty URLs: derive the route from REQUEST_URI.
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $path = rawurldecode($path);

        if (APP_BASE_PATH !== '' && strpos($path, APP_BASE_PATH) === 0) {
            $path = substr($path, strlen(APP_BASE_PATH));
        }

        $path = trim($path, '/');
        $path = preg_replace('#^(api/)?(index|app)\.php/?$#', '', $path);

        return $path === '' ? [] : explode('/', filter_var($path, FILTER_SANITIZE_URL));
    }
}
