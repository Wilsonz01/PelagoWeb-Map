<?php

// ============================================
// PELAGO ROV - SELF-CONTAINED SQLITE CONFIG
// Matches login.php schema & queries directly
// ============================================

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

// ============================================
// DATABASE CONNECTION (SQLite)
// ============================================

function db(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dbPath = sys_get_temp_dir() . '/pelago.sqlite';
        $pdo = new PDO('sqlite:' . $dbPath, null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        // Add MySQL-compatible NOW() function so login.php works untouched
        $pdo->sqliteCreateFunction('NOW', static fn(): string => gmdate('Y-m-d H:i:s'), 0);

        // Auto-create users table matching login.php columns
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                password_hash TEXT NOT NULL,
                role TEXT NOT NULL DEFAULT 'user',
                status TEXT NOT NULL DEFAULT 'active',
                last_login DATETIME DEFAULT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
    }

    return $pdo;
}

// ============================================
// HTML ESCAPING
// ============================================

function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// ============================================
// CSRF PROTECTION
// ============================================

function csrf_field(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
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

    $st = db()->prepare('SELECT id, name, email, role, status FROM users WHERE id = ?');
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