<?php
// includes/security.php
// Modul Keamanan Terpusat Numanke (Session Hardening, Security Headers, CSRF, Safe Upload, .env)

function send_security_headers() {
    if (headers_sent()) return;
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=()');
}

function get_env_config() {
    static $env_cache = null;
    if ($env_cache !== null) return $env_cache;

    $env_cache = [];
    $env_candidates = [
        __DIR__ . '/../.env',
        __DIR__ . '/.env',
        __DIR__ . '/../../.env'
    ];
    foreach ($env_candidates as $env_file) {
        if (file_exists($env_file)) {
            $lines = @file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if (is_array($lines)) {
                foreach ($lines as $line) {
                    $line = preg_replace('/^\xEF\xBB\xBF/', '', trim($line));
                    if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) continue;
                    list($k, $v) = explode('=', $line, 2);
                    $k = trim($k);
                    $v = trim($v);
                    if ((substr($v, 0, 1) === '"' && substr($v, -1) === '"') || (substr($v, 0, 1) === "'" && substr($v, -1) === "'")) {
                        $v = substr($v, 1, -1);
                    }
                    $env_cache[$k] = $v;
                }
            }
            break;
        }
    }
    return $env_cache;
}

function get_env_var($key, $default = null) {
    $env = get_env_config();
    return array_key_exists($key, $env) && $env[$key] !== '' ? $env[$key] : $default;
}

function start_secure_session() {
    if (session_status() === PHP_SESSION_ACTIVE) return;

    $is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? 80) == 443)
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $is_https,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

function require_admin_auth() {
    send_security_headers();
    start_secure_session();

    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: masuk.php");
        exit();
    }

    // Idle timeout 2 jam (7200 detik)
    if (isset($_SESSION['last_activity']) && (time() - (int)$_SESSION['last_activity']) > 7200) {
        session_unset();
        session_destroy();
        header("Location: masuk.php?timeout=1");
        exit();
    }
    $_SESSION['last_activity'] = time();
}

function csrf_token() {
    start_secure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function verify_csrf_token($token) {
    start_secure_session();
    if (empty($_SESSION['csrf_token']) || empty($token) || !is_string($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Validasi aman upload gambar: hanya izinkan JPG, PNG, WebP, GIF asli (bukan PHP shell)
 */
function validate_safe_image_upload($file, $max_bytes = 5242880) {
    if (!isset($file) || !is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'File tidak valid atau gagal diunggah.'];
    }
    if (($file['size'] ?? 0) <= 0 || $file['size'] > $max_bytes) {
        return ['ok' => false, 'error' => 'Ukuran file melebihi batas maksimal (5 MB).'];
    }

    $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $allowed_ext, true)) {
        return ['ok' => false, 'error' => 'Format file ditolak. Hanya JPG, PNG, WebP, dan GIF yang diizinkan.'];
    }

    $img_info = @getimagesize($file['tmp_name']);
    if ($img_info === false) {
        return ['ok' => false, 'error' => 'Isi file bukan gambar yang valid.'];
    }

    $allowed_mime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!in_array($img_info['mime'] ?? '', $allowed_mime, true)) {
        return ['ok' => false, 'error' => 'Tipe MIME gambar tidak diizinkan.'];
    }

    return ['ok' => true, 'ext' => $ext];
}
