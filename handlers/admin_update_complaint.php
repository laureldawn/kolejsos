<?php
// handlers/admin_update_complaint.php - Admin changes a complaint's status/priority.
// INPUT (POST): csrf_token, complaint_id, status_id, priority_id, remarks (optional)
// VALIDATION: admin session; POST + CSRF; IDs are integers; status must be Pending / In Progress /
//             Resolved (admins cannot set Withdrawn); priority must exist; complaint must exist and
//             not be Withdrawn; something must change or a remark must be given; remarks <= 1000 chars.
// TABLES AFFECTED: complaints (UPDATE status + priority), complaint_updates (INSERT history row).
// AFTER: redirects back to the complaint details page with a success/error message.
require_once __DIR__ . '/../includes/admin_auth.php';

$id = (int)($_POST['complaint_id'] ?? 0);
$back = $baseUrl . '/admin/complaint_details.php?id=' . $id;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $baseUrl . '/admin/complaints.php');
    exit;
}
if (!admin_csrf_valid()) {
    admin_flash('error', 'Security check failed. Please try again.');
    header('Location: ' . $back);
    exit;
}

$statusId   = (int)($_POST['status_id'] ?? 0);
$priorityId = (int)($_POST['priority_id'] ?? 0);
$remarks    = trim($_POST['remarks'] ?? '');

if ($id <= 0 || mb_strlen($remarks) > 1000) {
    admin_flash('error', 'Invalid input. Remarks can be at most 1000 characters.');
    header('Location: ' . $back);
    exit;
}

try {
    // Status must be one admins are allowed to set; priority must exist.
    $stmt = $conn->prepare("SELECT 1 FROM statuses WHERE Status_ID = ? AND Status_name IN ('Pending','In Progress','Resolved')");
    $stmt->bind_param('i', $statusId);
    $stmt->execute();
    $statusOk = (bool)$stmt->get_result()->fetch_row();
    $stmt->close();

    $stmt = $conn->prepare('SELECT 1 FROM complaint_priorities WHERE Priority_ID = ?');
    $stmt->bind_param('i', $priorityId);
    $stmt->execute();
    $priorityOk = (bool)$stmt->get_result()->fetch_row();
    $stmt->close();

    if (!$statusOk || !$priorityOk) {
        admin_flash('error', 'Please choose a valid status and priority.');
        header('Location: ' . $back);
        exit;
    }

    // Transaction: the complaint and its history row are saved together or not at all.
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        'SELECT c.Complaint_status_ID, c.Complaint_priority_ID, s.Status_name
         FROM complaints c JOIN statuses s ON s.Status_ID = c.Complaint_status_ID
         WHERE c.Complaint_ID = ? FOR UPDATE'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $current = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$current) {
        $conn->rollback();
        admin_flash('error', 'Complaint not found.');
        header('Location: ' . $baseUrl . '/admin/complaints.php');
        exit;
    }
    if ($current['Status_name'] === 'Withdrawn') {
        $conn->rollback();
        admin_flash('error', 'A withdrawn complaint cannot be updated.');
        header('Location: ' . $back);
        exit;
    }
    if ((int)$current['Complaint_status_ID'] === $statusId
        && (int)$current['Complaint_priority_ID'] === $priorityId && $remarks === '') {
        $conn->rollback();
        admin_flash('error', 'Nothing to update: change the status or priority, or add a remark.');
        header('Location: ' . $back);
        exit;
    }

    $stmt = $conn->prepare('UPDATE complaints SET Complaint_status_ID = ?, Complaint_priority_ID = ? WHERE Complaint_ID = ?');
    $stmt->bind_param('iii', $statusId, $priorityId, $id);
    $stmt->execute();
    $stmt->close();

    $remarkValue = ($remarks === '') ? null : $remarks;
    $stmt = $conn->prepare(
        'INSERT INTO complaint_updates (Update_complaint_ID, Update_updated_by, Update_status_ID, Update_priority_ID, Update_remarks)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('iiiis', $id, $adminId, $statusId, $priorityId, $remarkValue);
    $stmt->execute();
    $stmt->close();

    $conn->commit();
    admin_flash('success', 'Complaint updated.');
} catch (mysqli_sql_exception $e) {
    $conn->rollback();
    error_log('admin_update_complaint: ' . $e->getMessage());
    admin_flash('error', 'Could not save the update. Please try again.');
}
header('Location: ' . $back);
exit;
