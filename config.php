<?php
// =========================
// DATABASE CONFIG (RAILWAY)
// =========================
define('DB_HOST', 'zephyr.proxy.rlwy.net');
define('DB_USER', 'root');
define('DB_PASS', 'AWLCkCcRLTRTtuSRQrdHeMKTbLzhVYQW');
define('DB_NAME', 'railway');
define('DB_PORT', 27853);

// =========================
// SITE CONFIGURATION
// =========================
define('SITE_NAME', 'Habesha Kitchen');
define('SITE_TAGLINE', 'Authentic Ethiopian Cuisine');
define('SITE_URL', 'https://habesha-kitchen-u25c.onrender.com'); // change after deploy
define('CURRENCY', 'ETB');

// =========================
// DATABASE CONNECTION
// =========================
$conn = new mysqli(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME,
    DB_PORT
);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// =========================
// SESSION START
// =========================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =========================
// HELPER FUNCTIONS
// =========================

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function formatPrice($price) {
    return number_format($price, 2) . ' ' . CURRENCY;
}

function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
?>
