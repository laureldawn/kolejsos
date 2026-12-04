<?php
// Input: POST complaint_id, status_id, priority_id, remarks and CSRF token.
// Tables: complaints (UPDATE), complaint_updates (INSERT), statuses and priorities (validation).
// Response: redirect to complaint details with a session message; invalid requests are rejected.
require_once __DIR__ . '/../includes/auth.php';
require_role('Admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
if (!is_string($_POST['csrf'] ?? null) || empty($_SESSION['csrf'])) {
    http_response_code(403);
    exit('Invalid or expired form.');
}
csrf_check();
$options = ['options' => ['min_range' => 1]];
$id = filter_var($_POST['complaint_id'] ?? '', FILTER_VALIDATE_INT, $options);
$statusId = filter_var($_POST['status_id'] ?? '', FILTER_VALIDATE_INT, $options);
$priorityId = filter_var($_POST['priority_id'] ?? '', FILTER_VALIDATE_INT, $options);
$rawRemarks = $_POST['remarks'] ?? '';
if (!$id) {
    http_response_code(400);
    exit('Invalid complaint ID.');
}
$back = '/admin/complaint_details.php?id=' . $id;
if (!$statusId || !$priorityId || !is_string($rawRemarks) || mb_strlen(trim($rawRemarks)) > 1000) {
    $_SESSION['error_message'] = 'Invalid input. Choose a status and priority; remarks must be at most 1000 characters.';
    redirect($back);
}
$remarks = trim($rawRemarks);
$adminId = current_user()['id'];
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT 1 FROM statuses WHERE Status_ID = ? AND Status_name IN ('Pending','In Progress','Resolved')");
    $stmt->execute([$statusId]);
    $statusOk = (bool)$stmt->fetchColumn();
    $stmt->closeCursor();
    $stmt = $pdo->prepare('SELECT 1 FROM complaint_priorities WHERE Priority_ID = ?');
    $stmt->execute([$priorityId]);
    $priorityOk = (bool)$stmt->fetchColumn();
    $stmt->closeCursor();
    if (!$statusOk || !$priorityOk) {
        $pdo->rollBack();
        $_SESSION['error_message'] = 'Please choose a valid status and priority.';
        redirect($back);
    }
    // Lock the complaint so the current status is checked before writing.
    $stmt = $pdo->prepare('SELECT c.Complaint_status_ID, c.Complaint_priority_ID, s.Status_name FROM complaints c JOIN statuses s ON s.Status_ID = c.Complaint_status_ID WHERE c.Complaint_ID = ? FOR UPDATE');
    $stmt->execute([$id]);
    $current = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    if (!$current) {
        $pdo->rollBack();
        http_response_code(404);
        exit('Complaint not found.');
    }
    if ($current['Status_name'] === 'Withdrawn' || ((int)$current['Complaint_status_ID'] === $statusId && (int)$current['Complaint_priority_ID'] === $priorityId && $remarks === '')) {
        $pdo->rollBack();
        $_SESSION['error_message'] = $current['Status_name'] === 'Withdrawn' ? 'A withdrawn complaint cannot be updated.' : 'Nothing to update: change the status or priority, or add a remark.';
        redirect($back);
    }
    $stmt = $pdo->prepare('UPDATE complaints SET Complaint_status_ID = ?, Complaint_priority_ID = ?, Complaint_updated_at = CURRENT_TIMESTAMP WHERE Complaint_ID = ?');
    $stmt->execute([$statusId, $priorityId, $id]);
    $stmt = $pdo->prepare('INSERT INTO complaint_updates (Update_complaint_ID, Update_updated_by, Update_status_ID, Update_priority_ID, Update_remarks) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$id, $adminId, $statusId, $priorityId, $remarks === '' ? null : $remarks]);
    $pdo->commit();
    $_SESSION['success_message'] = 'Complaint updated.';
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    error_log('admin_update_complaint: ' . $ex->getMessage());
    $_SESSION['error_message'] = 'Could not save the update. Please try again.';
}
redirect($back);
