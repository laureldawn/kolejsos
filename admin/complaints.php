<?php
// admin/complaints.php - All complaints with search, filters and pagination.
// Input (GET): q, status, category, kolej, priority, page  (all optional)
// Reads: complaints, users, kolejs, categories, statuses, complaint_priorities.
require_once __DIR__ . '/../includes/auth.php';
require_role('Admin');
$baseUrl = BASE_URL;

// Dropdown data for the filter form
$statuses   = $pdo->query('SELECT Status_ID, Status_name FROM statuses ORDER BY Status_ID')->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query('SELECT Category_ID, Category_name FROM categories ORDER BY Category_name')->fetchAll(PDO::FETCH_ASSOC);
$kolejs     = $pdo->query('SELECT Kolej_ID, Kolej_name FROM kolejs ORDER BY Kolej_name')->fetchAll(PDO::FETCH_ASSOC);
$priorities = $pdo->query('SELECT Priority_ID, Priority_level FROM complaint_priorities ORDER BY Priority_ID')->fetchAll(PDO::FETCH_ASSOC);

// Read filters. Status accepts an ID or a name (the dashboard cards link by name).
$q        = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$q = mb_substr($q, 0, 200);
$status   = (is_string($_GET['status'] ?? null) ? $_GET['status'] : '');
$category = (int)((is_string($_GET['category'] ?? null) ? $_GET['category'] : 0));
$kolej    = (int)((is_string($_GET['kolej'] ?? null) ? $_GET['kolej'] : 0));
$priority = (int)((is_string($_GET['priority'] ?? null) ? $_GET['priority'] : 0));
foreach ($statuses as $s) {
    if ($status === $s['Status_name']) { $status = (string)$s['Status_ID']; }
}
$status = (int)$status;

// Build WHERE clause - values are always bound, never concatenated.
$where = []; $params = [];
if ($q !== '') {
    $where[] = '(c.Complaint_title LIKE ? OR c.Complaint_description LIKE ? OR u.User_full_name LIKE ?
                 OR u.User_matric_no LIKE ? OR c.Complaint_location_detail LIKE ? OR c.Complaint_ID = ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like, $like, ctype_digit($q) ? (int)$q : 0);
}
$filters = [['c.Complaint_status_ID', $status], ['c.Complaint_category_ID', $category],
            ['c.Complaint_kolej_ID', $kolej], ['c.Complaint_priority_ID', $priority]];
foreach ($filters as [$col, $val]) {
    if ($val > 0) { $where[] = "$col = ?"; $params[] = $val; }
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$from = 'FROM complaints c
         JOIN users u ON u.User_ID = c.Complaint_user_ID
         JOIN kolejs k ON k.Kolej_ID = c.Complaint_kolej_ID
         JOIN categories cat ON cat.Category_ID = c.Complaint_category_ID
         JOIN statuses s ON s.Status_ID = c.Complaint_status_ID
         JOIN complaint_priorities p ON p.Priority_ID = c.Complaint_priority_ID';

// Count for pagination
$stmt = $pdo->prepare("SELECT COUNT(*) $from $whereSql");
$stmt->execute($params);
$totalRows = (int)$stmt->fetchColumn();
$stmt->closeCursor();

$perPage = 10;
$pages   = max(1, (int)ceil($totalRows / $perPage));
$page    = min(max(1, (int)((is_string($_GET['page'] ?? null) ? $_GET['page'] : 1))), $pages);
$offset  = ($page - 1) * $perPage;   // ints only, safe to place in SQL

$stmt = $pdo->prepare(
    "SELECT c.Complaint_ID, c.Complaint_title, c.Complaint_location_detail, c.Complaint_submitted_at,
            u.User_full_name, u.User_matric_no, k.Kolej_name, cat.Category_name, s.Status_name, p.Priority_level
     $from $whereSql
     ORDER BY c.Complaint_submitted_at DESC, c.Complaint_ID DESC
     LIMIT $perPage OFFSET $offset"
);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$stmt->closeCursor();

// Keep filters in the pagination links
$qs = array_filter(['q' => $q, 'status' => $status ?: '', 'category' => $category ?: '',
                    'kolej' => $kolej ?: '', 'priority' => $priority ?: ''], fn($v) => $v !== '');

function admin_select(string $name, string $label, array $opts, string $idKey, string $textKey, int $selected): void
{
    echo '<select name="' . $name . '" class="form-select form-select-sm"><option value="">' . e($label) . '</option>';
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
    <main class="dashboard-content">
<h1 class="h3 mb-3">All Complaints</h1>

<form method="get" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-12 col-lg-4">
            <input type="search" name="q" value="<?= e($q) ?>" class="form-control form-control-sm"
                   placeholder="Search title, student, matric no, location or ID">
        </div>
        <div class="col-6 col-lg-2"><?php admin_select('status', 'All statuses', $statuses, 'Status_ID', 'Status_name', $status); ?></div>
        <div class="col-6 col-lg-2"><?php admin_select('category', 'All categories', $categories, 'Category_ID', 'Category_name', $category); ?></div>
        <div class="col-6 col-lg-2"><?php admin_select('kolej', 'All kolejs', $kolejs, 'Kolej_ID', 'Kolej_name', $kolej); ?></div>
        <div class="col-6 col-lg-2"><?php admin_select('priority', 'All priorities', $priorities, 'Priority_ID', 'Priority_level', $priority); ?></div>
    </div>
    <div class="mt-2 d-flex gap-2">
        <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i> Search</button>
        <a class="btn btn-outline-secondary btn-sm" href="complaints.php">Reset</a>
        <span class="ms-auto small text-muted align-self-center"><?= $totalRows ?> result(s)</span>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>ID</th><th>Title</th><th>Student</th><th>Kolej</th><th>Category</th><th>Priority</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td>#<?= (int)$r['Complaint_ID'] ?></td>
                    <td><?= e($r['Complaint_title']) ?><div class="small text-muted"><?= e($r['Complaint_location_detail']) ?></div></td>
                    <td><?= e($r['User_full_name']) ?><div class="small text-muted"><?= e($r['User_matric_no'] ?? '') ?></div></td>
                    <td><?= e($r['Kolej_name']) ?></td>
                    <td><?= e($r['Category_name']) ?></td>
                    <td><?= e($r['Priority_level']) ?></td>
                    <td><?= e($r['Status_name']) ?></td>
                    <td class="small"><?= e($r['Complaint_submitted_at']) ?></td>
                    <td><a class="btn btn-outline-primary btn-sm" href="complaint_details.php?id=<?= (int)$r['Complaint_ID'] ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="9" class="text-center text-muted py-4">No complaints match your search.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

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
    </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
