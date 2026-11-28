<?php

// ============================================
// PELAGO ROV - DATABASE CONFIGURATION
// Supports XAMPP and Docker
// ============================================

define('DB_HOST', 'sql303.infinityfree.com'); // paste your exact MySQL Host Name
define('DB_NAME', 'if0_43554991_Pelago_DB');     // your MySQL DB Name
define('DB_USER', 'if0_43554991');            // your MySQL User Name
define('DB_PASS', '0126navarez');   // paste the password from Account Details

// ============================================
// SESSION CONFIGURATION
// ============================================

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS'])
                     && $_SERVER['HTTPS'] !== 'off',
    ]);

    session_start();
}

// ============================================
// DATABASE CONNECTION
// ============================================

function db(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST .
            ';dbname=' . DB_NAME .
            ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    return $pdo;
}

// ============================================
// HTML ESCAPING
// ============================================

function e(?string $s): string {
    return htmlspecialchars(
        (string)$s,
        ENT_QUOTES,
        'UTF-8'
    );
}

// ============================================
// CSRF PROTECTION
// ============================================

function csrf_field(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

    return '<input type="hidden" name="csrf" value="' .
        e($_SESSION['csrf']) . '">';
}

function check_csrf(): void {
    if (
        !isset($_SESSION['csrf'], $_POST['csrf']) ||
        !hash_equals($_SESSION['csrf'], $_POST['csrf'])
    ) {
        http_response_code(419);
        exit('Session expired. Go back, refresh the page and try again.');
    }
}

// ============================================
// CURRENT USER
// ============================================

function current_user(): ?array {
    static $cache = false;

    if ($cache !== false) {
        return $cache;
    }

    if (empty($_SESSION['uid'])) {
        return $cache = null;
    }

    $st = db()->prepare(
        'SELECT id, name, email, role, status FROM users WHERE id = ?'
    );

    $st->execute([$_SESSION['uid']]);
    $row = $st->fetch();

    if (!$row || $row['status'] !== 'active') {
        $_SESSION = [];
        session_regenerate_id(true);
        return $cache = null;
    }

    return $cache = $row;
}

// ============================================
// LOGIN REQUIREMENT
// ============================================

function require_login(): array {
    $u = current_user();

    if (!$u) {
        header('Location: login.php');
        exit;
    }

    return $u;
}

// ============================================
// ADMIN REQUIREMENT
// ============================================

function require_admin(): array {
    $u = require_login();

    if ($u['role'] !== 'admin') {
        header('Location: map.php');
        exit;
    }

    return $u;
}
