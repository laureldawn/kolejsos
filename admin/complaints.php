<?php
// admin/complaints.php - All complaints with search, filters and pagination.
// Input (GET): q, status, category, kolej, priority, page  (all optional)
// Reads: complaints, users, kolejs, categories, statuses, complaint_priorities.
require_once __DIR__ . '/../includes/auth.php';
require_role('Admin');
$baseUrl = BASE_URL;

// Reuse shared complaint filtering and pagination logic.
require_once __DIR__ . '/../includes/complaint_query.php';

try {
    $result = get_admin_complaints($pdo, $_GET);

} catch (InvalidArgumentException $e) {
    http_response_code(400);
    exit('Invalid filter input.');

} catch (Throwable $e) {
    error_log('Admin complaint query error: ' . $e->getMessage());

    http_response_code(500);
    exit('Unable to retrieve complaints. Please try again.');
}

// Prepare data for the existing interface.
$statuses   = $result['statuses'];
$categories = $result['categories'];
$kolejs     = $result['kolejs'];
$priorities = $result['priorities'];

$q        = $result['q'];
$status   = $result['status'];
$category = $result['category'];
$kolej    = $result['kolej'];
$priority = $result['priority'];

$rows      = $result['rows'];
$totalRows = $result['totalRows'];
$perPage   = $result['perPage'];
$pages     = $result['pages'];
$page      = $result['page'];
$qs        = $result['qs'];
function admin_select(string $name, string $label, array $opts, string $idKey, string $textKey, int $selected): void
{
    echo '<select name="' . $name . '" class="form-select" aria-label="' . e($label) . '"><option value="">' . e($label) . '</option>';
    foreach ($opts as $o) {
        $sel = ((int)$o[$idKey] === $selected) ? ' selected' : '';
        echo '<option value="' . (int)$o[$idKey] . '"' . $sel . '>' . e($o[$textKey]) . '</option>';
    }
    echo '</select>';
}

$pageTitle = 'All Complaints';
$layoutRole = 'admin';
require __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-layout">
    <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
    <main class="dashboard-content admin-portal">
<h1 class="admin-title mb-3">All Complaints</h1>

<form method="get"
      id="adminComplaintFilters"
      class="card card-body mb-3 admin-filter"
      data-endpoint="<?= e($baseUrl) ?>/handlers/filter_complaints.php">
    <h2 class="admin-section-title"><i class="bi bi-sliders"></i> Search &amp; Filter</h2>
    <div class="row g-3">
        <div class="col-12 col-lg-4">
            <input type="search" name="q" value="<?= e($q) ?>" class="form-control" aria-label="Search complaints"
                   placeholder="Search title, student, matric no, location or ID">
        </div>
        <div class="col-6 col-lg-2"><?php admin_select('status', 'All statuses', $statuses, 'Status_ID', 'Status_name', $status); ?></div>
        <div class="col-6 col-lg-2"><?php admin_select('category', 'All categories', $categories, 'Category_ID', 'Category_name', $category); ?></div>
        <div class="col-6 col-lg-2"><?php admin_select('kolej', 'All kolejs', $kolejs, 'Kolej_ID', 'Kolej_name', $kolej); ?></div>
        <div class="col-6 col-lg-2"><?php admin_select('priority', 'All priorities', $priorities, 'Priority_ID', 'Priority_level', $priority); ?></div>
    </div>
    <div class="mt-3 d-flex flex-wrap gap-2">
        <button id="adminApplyFilters"
                class="btn btn-primary btn-sm"
                type="submit">
            <i class="bi bi-search"></i> Search
        </button>
        <a id="adminResetFilters"
            class="btn btn-outline-secondary btn-sm"
            href="complaints.php">Reset</a>
        <span id="adminFilterMessage"
            class="ms-auto small text-muted align-self-center"
            role="status"
            aria-live="polite">
            <?= $totalRows ?> result(s)
        </span>
    </div>
</form>

<div class="card">
    <div class="card-header"><strong>Complaint Records</strong></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>ID</th><th>Title</th><th>Student</th><th>Kolej</th><th>Category</th><th>Priority</th><th>Status</th><th>Submitted</th><th>Actions</th></tr></thead>
            <tbody id="adminComplaintTableBody">
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td>#<?= (int)$r['Complaint_ID'] ?></td>
                    <td><?= e($r['Complaint_title']) ?><div class="small text-muted"><?= e($r['Complaint_location_detail']) ?></div></td>
                    <td><?= e($r['User_full_name']) ?><div class="small text-muted"><?= e($r['User_matric_no'] ?? '') ?></div></td>
                    <td><?= e($r['Kolej_name']) ?></td>
                    <td><?= e($r['Category_name']) ?></td>
                    <td><span class="admin-badge priority-<?= e(strtolower(str_replace(' ', '-', $r['Priority_level']))) ?>"><?= e($r['Priority_level']) ?></span></td>
                    <td><span class="admin-badge status-<?= e(strtolower(str_replace(' ', '-', $r['Status_name']))) ?>"><?= e($r['Status_name']) ?></span></td>
                    <td class="small"><?= e($r['Complaint_submitted_at'] ? date('d/m/Y h:i A', strtotime($r['Complaint_submitted_at'])) : '-') ?></td>
                    <td><a class="btn btn-outline-primary btn-sm" href="complaint_details.php?id=<?= (int)$r['Complaint_ID'] ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="9" class="text-center text-muted py-4">No complaints match your search.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div id="adminComplaintPagination">
<?php if ($pages > 1): ?>
    <nav class="mt-3" aria-label="Complaint pages">
        <ul class="pagination pagination-sm justify-content-center">
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?<?= e(http_build_query($qs + ['page' => $i])) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>
</div>
    </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
