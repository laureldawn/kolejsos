<?php
/**
 * includes/auth.php -- shared session + access-control helpers (Member 2).
 * Everyone includes this at the top of every page:   require_once __DIR__ . '/../includes/auth.php';
 *
 * Protect a page:
 *   require_role('Student');   // student pages  (Member 3)
 *   require_role('Admin');     // admin pages    (Member 4)
 */
require_once __DIR__ . '/../config/database.php';
if (!defined('BASE_URL')) {
    define('BASE_URL', getenv('KOLEJSOS_BASE_URL') !== false ? getenv('KOLEJSOS_BASE_URL') : '/kolejsos');
}

// --- Secure session cookie settings (must be set BEFORE session_start) ---
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,          // cookie dies when browser closes
        'path'     => '/',
        'secure'   => $isHttps,   // only sent over HTTPS when site is on HTTPS
        'httponly' => true,       // JavaScript cannot read the session cookie
        'samesite' => 'Lax',      // basic CSRF protection for cross-site requests
    ]);
    session_start();
}

const SESSION_IDLE_LIMIT = 1800; // auto logout after 30 min of inactivity

/** Escape output (use for EVERY value printed into HTML -> prevents XSS). */
function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/** Redirect and stop. $path is relative to BASE_URL, e.g. '/login.php'. */
function redirect(string $path): void {
    header('Location: ' . BASE_URL . $path);
    exit;
}

/** Where each role lands after login. */
function dashboard_for(string $role): string {
    return $role === 'Admin' ? '/admin/dashboard.php' : '/student/dashboard.php';
}

function is_logged_in(): bool {
    return isset($_SESSION['user_id'], $_SESSION['role']);
}

/** Logged-in user's data, or null. */
function current_user(): ?array {
    return is_logged_in() ? [
        'id'   => (int)$_SESSION['user_id'],
        'name' => $_SESSION['full_name'],
        'role' => $_SESSION['role'],
    ] : null;
}

/** Block page unless logged in. Also handles idle timeout + stops browser caching protected pages. */
function require_login(): void {
    header('Cache-Control: no-store, no-cache, must-revalidate'); // Back button after logout shows nothing
    if (!is_logged_in()) {
        redirect('/login.php?msg=login_required');
    }
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_IDLE_LIMIT) {
        destroy_session();
        redirect('/login.php?msg=timeout');
    }
    $_SESSION['last_activity'] = time();
}

/** RBAC: only allow the given role. Direct URL access by the wrong role gets 403. */
function require_role(string $role): void {
    require_login();
    if ($_SESSION['role'] !== $role) {
        http_response_code(403);
        exit('403 Forbidden: you do not have permission to access this page.');
    }
}

/** Fully end the session (used by logout and timeout). */
function destroy_session(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/** CSRF token for every POST form (Member 3 / 4: use these in your forms too). */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_check(): void {
    $sent = $_POST['csrf'] ?? null;
    $expected = $_SESSION['csrf'] ?? null;

    if (
        !is_string($sent) ||
        !is_string($expected) ||
        $sent === '' ||
        $expected === '' ||
        !hash_equals($expected, $sent)
    ) {
        http_response_code(403);
        exit('Invalid or expired form. Please go back and try again.');
    }
}
