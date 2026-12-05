
<?php
// Input: GET id (Image_ID).
// Reads complaint_images and complaints.
// Returns image only to its owner or an authenticated admin.
ob_start();

require_once __DIR__ . '/../includes/auth.php';
require_login();

$user = current_user();

if (!in_array($user['role'], ['Student', 'Admin'], true)) {
    http_response_code(403);
    exit('Access denied.');
}

$id = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (!$id) {
    http_response_code(400);
    exit('Invalid image ID.');
}

$sql = "SELECT i.Image_file_name, i.Image_mime_type
        FROM complaint_images i
        JOIN complaints c
          ON i.Image_complaint_ID = c.Complaint_ID
        WHERE i.Image_ID = ?";

$params = [$id];

// Students may only view evidence from their own complaints.
if ($user['role'] === 'Student') {
    $sql .= " AND c.Complaint_user_ID = ?";
    $params[] = $user['id'];
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$image = $stmt->fetch();

if (!$image) {
    http_response_code(404);
    exit('Image not found.');
}

// Accept only generated JPEG and PNG filenames.
$filename = $image['Image_file_name'];

if (!preg_match('/\A[a-f0-9]{32}\.(jpg|png)\z/', $filename)) {
    http_response_code(404);
    exit('Image not found.');
}

$allowedTypes = ['image/jpeg', 'image/png'];

if (!in_array($image['Image_mime_type'], $allowedTypes, true)) {
    http_response_code(404);
    exit('Image not found.');
}

$path = __DIR__ . '/../uploads/complaints/' . $filename;

if (!is_file($path) || !is_readable($path)) {
    http_response_code(404);
    exit('Image not found.');
}

session_write_close();

// Clear buffered output before sending binary image data.
while (ob_get_level() > 0) {
    ob_end_clean();
}

header('Content-Type: ' . $image['Image_mime_type']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
header('Content-Disposition: inline');

readfile($path);
exit;
