<?php
/**
 * logout.php -- ends an authenticated session.
 * DATA IN: POST CSRF token and session cookie. TABLES: none.
 * REDIRECT: login.php?msg=logged_out
 */
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Logout requires a POST request.');
}

require_login();
// Reject malformed or missing tokens before calling the shared helper.
if (!isset($_POST['csrf'], $_SESSION['csrf']) || !is_string($_POST['csrf']) || $_SESSION['csrf'] === '') {
    http_response_code(403);
    exit('Invalid or expired form. Please go back and try again.');
}
csrf_check();
destroy_session();
redirect('/login.php?msg=logged_out');
