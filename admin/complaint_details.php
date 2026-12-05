<?php
// admin/complaint_details.php - One complaint: details, images, update form, update history.
// Input (GET): id = Complaint_ID.
// Reads: complaints, users, kolejs, categories, statuses, complaint_priorities,
//        complaint_images, complaint_updates. The form posts to handlers/admin_update_complaint.php.
require_once __DIR__ . '/../includes/auth.php';
require_role('Admin');
$baseUrl = BASE_URL;

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    http_response_code(400);
    exit('Invalid complaint ID.');
}

$stmt = $pdo->prepare(
    'SELECT c.*, u.User_full_name, u.User_matric_no, u.User_email, u.User_ph_no, u.User_room_no,
            k.Kolej_name, cat.Category_name, s.Status_name, p.Priority_level
     FROM complaints c
     JOIN users u ON u.User_ID = c.Complaint_user_ID
     JOIN kolejs k ON k.Kolej_ID = c.Complaint_kolej_ID
     JOIN categories cat ON cat.Category_ID = c.Complaint_category_ID
     JOIN statuses s ON s.Status_ID = c.Complaint_status_ID
     JOIN complaint_priorities p ON p.Priority_ID = c.Complaint_priority_ID
     WHERE c.Complaint_ID = ?'
);
$stmt->execute([$id]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);
$stmt->closeCursor();

if (!$c) {
    http_response_code(404);
    exit('Complaint not found.');
}

$stmt = $pdo->prepare('SELECT Image_ID, Image_file_name, Image_file_path FROM complaint_images WHERE Image_complaint_ID = ? ORDER BY Image_ID');
$stmt->execute([$id]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);
$stmt->closeCursor();

// Update history, newest first, with the admin/student who made each change
$stmt = $pdo->prepare(
    'SELECT cu.Update_remarks, cu.Update_created_at, u.User_full_name, s.Status_name, p.Priority_level
     FROM complaint_updates cu
     JOIN users u ON u.User_ID = cu.Update_updated_by
     JOIN statuses s ON s.Status_ID = cu.Update_status_ID
     JOIN complaint_priorities p ON p.Priority_ID = cu.Update_priority_ID
     WHERE cu.Update_complaint_ID = ?
     ORDER BY cu.Update_created_at DESC, cu.Update_ID DESC'
);
$stmt->execute([$id]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);
$stmt->closeCursor();

// Admins may set Pending / In Progress / Resolved only (Withdrawn is student-only).
$statusOpts = $pdo->query("SELECT Status_ID, Status_name FROM statuses WHERE Status_name IN ('Pending','In Progress','Resolved') ORDER BY Status_ID")->fetchAll(PDO::FETCH_ASSOC);
$priorityOpts = $pdo->query('SELECT Priority_ID, Priority_level FROM complaint_priorities ORDER BY Priority_ID')->fetchAll(PDO::FETCH_ASSOC);
$locked = ($c['Status_name'] === 'Withdrawn');

$success = $_SESSION['success_message'] ?? null;
$error = $_SESSION['error_message'] ?? null;
unset($_SESSION['success_message'], $_SESSION['error_message']);
$pageTitle = 'Complaint #' . $id;
$layoutRole = 'admin';
require __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-layout">
    <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
    <main class="dashboard-content admin-portal">
<a href="<?= e($baseUrl) ?>/admin/complaints.php"
   class="btn btn-outline-secondary mb-3">
    <i class="bi bi-arrow-left me-2"></i> Back to all complaints
</a>
<div class="d-flex flex-wrap justify-content-between align-items-center my-2">
    <h1 class="admin-title mb-0">#<?= $id ?> &middot; <?= e($c['Complaint_title']) ?></h1>
    <div><span class="admin-badge status-<?= e(strtolower(str_replace(' ', '-', $c['Status_name']))) ?>"><?= e($c['Status_name']) ?></span> <span class="admin-badge priority-<?= e(strtolower(str_replace(' ', '-', $c['Priority_level']))) ?>"><?= e($c['Priority_level']) ?></span></div>
</div>

<?php if ($success): ?><div class="alert alert-success" role="status"><?= e($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header"><strong>Complaint details</strong></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Category</dt><dd class="col-sm-8"><?= e($c['Category_name']) ?></dd>
                    <dt class="col-sm-4">Kolej</dt><dd class="col-sm-8"><?= e($c['Kolej_name']) ?></dd>
                    <dt class="col-sm-4">Location</dt><dd class="col-sm-8"><?= e($c['Complaint_location_type']) ?> &ndash; <?= e($c['Complaint_location_detail']) ?></dd>
                    <dt class="col-sm-4">Description</dt><dd class="col-sm-8"><?= nl2br(e($c['Complaint_description'])) ?></dd>
                    <dt class="col-sm-4">Submitted</dt><dd class="col-sm-8"><?= e($c['Complaint_submitted_at'] ? date('d/m/Y h:i A', strtotime($c['Complaint_submitted_at'])) : '-') ?></dd>
                    <dt class="col-sm-4">Last updated</dt><dd class="col-sm-8"><?= e($c['Complaint_updated_at'] ? date('d/m/Y h:i A', strtotime($c['Complaint_updated_at'])) : '-') ?></dd>
                </dl>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><strong>Student</strong></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Name</dt><dd class="col-sm-8"><?= e($c['User_full_name']) ?></dd>
                    <dt class="col-sm-4">Matric no.</dt><dd class="col-sm-8"><?= e($c['User_matric_no'] ?? '-') ?></dd>
                    <dt class="col-sm-4">Email</dt><dd class="col-sm-8"><?= e($c['User_email']) ?></dd>
                    <dt class="col-sm-4">Phone</dt><dd class="col-sm-8"><?= e($c['User_ph_no'] ?? '-') ?></dd>
                    <dt class="col-sm-4">Room</dt><dd class="col-sm-8"><?= e($c['User_room_no'] ?? '-') ?></dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><strong>Uploaded images</strong></div>
            <div class="card-body">
                <?php if (!$images): ?>
                    <p class="text-muted mb-0">No images were uploaded for this complaint.</p>
                <?php else: ?>
                    <div class="row g-2">
                        <?php foreach ($images as $img): ?>
                            <div class="col-6 col-md-4">
                                <a href="<?= e($baseUrl . '/handlers/view_image.php?id=' . (int)$img['Image_ID']) ?>" target="_blank" rel="noopener">
                                    <img src="<?= e($baseUrl . '/handlers/view_image.php?id=' . (int)$img['Image_ID']) ?>"
                                         alt="<?= e($img['Image_file_name']) ?>" class="img-fluid rounded border">
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header"><strong>Update status / priority</strong></div>
            <div class="card-body">
                <?php if ($locked): ?>
                    <div class="alert alert-secondary mb-0">This complaint was withdrawn by the student and can no longer be updated.</div>
                <?php else: ?>
                    <form method="post" action="<?= e($baseUrl) ?>/handlers/admin_update_complaint.php">
                        <?= csrf_field() ?>
                        <input type="hidden" name="complaint_id" value="<?= $id ?>">
                        <div class="mb-3">
                            <label class="form-label" for="status_id">Status</label>
                            <select class="form-select" id="status_id" name="status_id" required>
                                <?php foreach ($statusOpts as $o): ?>
                                    <option value="<?= (int)$o['Status_ID'] ?>" <?= (int)$o['Status_ID'] === (int)$c['Complaint_status_ID'] ? 'selected' : '' ?>><?= e($o['Status_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="priority_id">Priority</label>
                            <select class="form-select" id="priority_id" name="priority_id" required>
                                <?php foreach ($priorityOpts as $o): ?>
                                    <option value="<?= (int)$o['Priority_ID'] ?>" <?= (int)$o['Priority_ID'] === (int)$c['Complaint_priority_ID'] ? 'selected' : '' ?>><?= e($o['Priority_level']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="remarks">Remarks <span class="text-muted small">(optional, max 1000 characters)</span></label>
                            <textarea class="form-control" id="remarks" name="remarks" rows="3" maxlength="1000"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Save update</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><strong>Update history</strong></div>
            <ul class="list-group list-group-flush">
                <?php foreach ($history as $h): ?>
                    <li class="list-group-item">
                        <div><span class="admin-badge status-<?= e(strtolower(str_replace(' ', '-', $h['Status_name']))) ?>"><?= e($h['Status_name']) ?></span> <span class="admin-badge priority-<?= e(strtolower(str_replace(' ', '-', $h['Priority_level']))) ?>"><?= e($h['Priority_level']) ?></span></div>
                        <?php if ($h['Update_remarks'] !== null && $h['Update_remarks'] !== ''): ?>
                            <div class="mt-1"><?= nl2br(e($h['Update_remarks'])) ?></div>
                        <?php endif; ?>
                        <div class="small text-muted mt-1"><?= e($h['User_full_name']) ?> &middot; <?= e($h['Update_created_at'] ? date('d/m/Y h:i A', strtotime($h['Update_created_at'])) : '-') ?></div>
                    </li>
                <?php endforeach; ?>
                <?php if (!$history): ?><li class="list-group-item text-muted">No updates recorded yet.</li><?php endif; ?>
            </ul>
        </div>
    </div>
</div>
    </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
