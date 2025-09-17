<?php
// config.php - Database credentials and helper functions

// --- Database credentials ---
if (!defined('DB_HOST')) define('DB_HOST', '127.0.0.1');
if (!defined('DB_NAME')) define('DB_NAME', 'mpumalanga_tourism');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');

// --- Base URL ---
// Adjust if served from a subfolder, e.g. '/mpumalanga_final_site/'
if (!defined('BASE_URL')) define('BASE_URL', '/mpumalanga_final_site/');

// --- Database connection ---
if (!function_exists('getPDO')) {
    function getPDO() {
        static $pdo = null;
        if ($pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            try {
                $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (Exception $e) {
                die('DB Connection failed: ' . $e->getMessage());
            }
        }
        return $pdo;
    }
}

// --- Session handling ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Authentication helpers ---
if (!function_exists('isLoggedIn')) {
    function isLoggedIn() {
        return !empty($_SESSION['user_id']);
    }
}

if (!function_exists('currentUser')) {
    function currentUser($pdo = null) {
        if (!isLoggedIn()) return null;
        $pdo = $pdo ?: getPDO();
        $st = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
        $st->execute([$_SESSION['user_id']]);
        return $st->fetch();
    }
}

if (!function_exists('requireLogin')) {
    function requireLogin() {
        if (!isLoggedIn()) {
            header('Location: ' . BASE_URL . 'login.php?next=' . urlencode($_SERVER['REQUEST_URI']));
            exit;
        }
    }
}

if (!function_exists('requireAdmin')) {
    function requireAdmin() {
        $u = currentUser();
        if (!$u || $u['role'] !== 'admin') {
            header('HTTP/1.1 403 Forbidden');
            echo 'Access denied';
            exit;
        }
    }
}

// --- Asset versioning (cache busting) ---
if (!function_exists('asset')) {
    function asset($path) {
        $file = __DIR__ . '/assets/' . ltrim($path, '/');
        $v = file_exists($file) ? filemtime($file) : time();
        return BASE_URL . 'assets/' . ltrim($path, '/') . '?v=' . $v;
    }
}
