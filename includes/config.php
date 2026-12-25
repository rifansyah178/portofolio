<?php
/**
 * Konfigurasi Database & Aplikasi
 * Portfolio Luxury Black & Gold
 */

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi Database
// Pilihan: 'sqlite' (otomatis tanpa konfigurasi user/password) atau 'mysql'
define('DB_TYPE', 'sqlite');

// Konfigurasi SQLite
define('SQLITE_FILE', __DIR__ . '/../database/portfolio.sqlite');

// Konfigurasi MySQL (aktifkan jika DB_TYPE diubah ke 'mysql')
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'portfolio_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Konfigurasi Upload
define('UPLOAD_DIR', __DIR__ . '/../uploads/projects/');
define('UPLOAD_URL', 'uploads/projects/');
define('PROFILE_UPLOAD_DIR', __DIR__ . '/../uploads/profile/');
define('PROFILE_UPLOAD_URL', 'uploads/profile/');

// Keamanan CSRF Token Helper
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Sanitasi output HTML
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Flash Message Helpers
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type, // 'success' atau 'error'
        'message' => $message
    ];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Format URL otomatis (auto prepend mailto:, https://, atau wa.me/)
 */
function format_link_url($url) {
    $url = trim($url ?? '');
    if (empty($url)) {
        return '';
    }
    // Jika sudah diawali protokol atau anchor
    if (preg_match('~^(https?://|mailto:|tel:|#)~i', $url)) {
        return $url;
    }
    // Jika format email (mengandung @ dan tidak ada slash '/')
    if (filter_var($url, FILTER_VALIDATE_EMAIL) || (strpos($url, '@') !== false && strpos($url, '/') === false)) {
        return 'mailto:' . $url;
    }
    // Jika format link wa.me
    if (stripos($url, 'wa.me') === 0 || stripos($url, 'api.whatsapp.com') === 0) {
        return 'https://' . $url;
    }
    // Jika nomor handphone WhatsApp (contoh: 0812xxx atau +62812xxx)
    $cleanPhone = preg_replace('/[\s\-]/', '', $url);
    if (preg_match('/^\+?[0-9]{8,16}$/', $cleanPhone)) {
        $num = preg_replace('/[^0-9]/', '', $cleanPhone);
        if (substr($num, 0, 1) === '0') {
            $num = '62' . substr($num, 1);
        }
        return 'https://wa.me/' . $num;
    }
    // Default URL web: tambahkan https://
    return 'https://' . $url;
}

