<?php
/**
 * Admin complaint filtering AJAX endpoint.
 *
 * Input: GET q, status, category, kolej, priority, page.
 * Tables: complaints and related lookup tables.
 * Output: JSON containing matching complaints and pagination.
 * Access: Authenticated administrators only.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/complaint_query.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

// Reusable JSON response.
function json_response(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

// Reject unauthenticated requests.
if (!is_logged_in()) {
    json_response(401, [
        'success' => false,
        'message' => 'Please log in to continue.'
    ]);
}

// Enforce the existing session timeout.
if (
    isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity']) > SESSION_IDLE_LIMIT
) {
    destroy_session();

    json_response(401, [
        'success' => false,
        'message' => 'Your session has expired. Please log in again.'
    ]);
}

// Restrict access to administrators.
if ($_SESSION['role'] !== 'Admin') {
    json_response(403, [
        'success' => false,
        'message' => 'Access denied.'
    ]);
}

// Only allow read-only GET requests.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');

    json_response(405, [
        'success' => false,
        'message' => 'Method not allowed.'
    ]);
}

$_SESSION['last_activity'] = time();

// Release the session lock before querying the database.
session_write_close();

try {
    // Reuse the shared database filtering logic.
    $result = get_admin_complaints($pdo, $_GET);

    json_response(200, [
        'success' => true,
        'complaints' => $result['rows'],
        'count' => $result['totalRows'],
        'pagination' => [
            'page' => $result['page'],
            'pages' => $result['pages'],
            'perPage' => $result['perPage']
        ]
    ]);

} catch (InvalidArgumentException $e) {
    json_response(400, [
        'success' => false,
        'message' => $e->getMessage()
    ]);

} catch (Throwable $e) {
    // Log technical errors without exposing database details.
    error_log('Complaint AJAX error: ' . $e->getMessage());

    json_response(500, [
        'success' => false,
        'message' => 'Unable to retrieve complaints. Please try again.'
    ]);
}