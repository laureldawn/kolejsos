<?php
// admin/dashboard.php - Admin dashboard with complaint statistics.
// Reads: statuses, complaints (counts), plus joins for the recent-complaints table.
require_once __DIR__ . '/../includes/admin_auth.php';

// Count complaints per status (LEFT JOIN so statuses with 0 complaints still show)
$counts = [];
$res = $conn->query(
    'SELECT s.Status_name, COUNT(c.Complaint_ID) AS total
     FROM statuses s LEFT JOIN complaints c ON c.Complaint_status_ID = s.Status_ID
     GROUP BY s.Status_ID, s.Status_name'
);
while ($row = $res->fetch_assoc()) {
    $counts[$row['Status_name']] = (int)$row['total'];
}
$total = array_sum($counts);

// 5 most recent complaints
$recent = $conn->query(
    'SELECT c.Complaint_ID, c.Complaint_title, c.Complaint_submitted_at,
            u.User_full_name, k.Kolej_name, s.Status_name, p.Priority_level
     FROM complaints c
     JOIN users u ON u.User_ID = c.Complaint_user_ID
     JOIN kolejs k ON k.Kolej_ID = c.Complaint_kolej_ID
     JOIN statuses s ON s.Status_ID = c.Complaint_status_ID
     JOIN complaint_priorities p ON p.Priority_ID = c.Complaint_priority_ID
     ORDER BY c.Complaint_submitted_at DESC LIMIT 5'
)->fetch_all(MYSQLI_ASSOC);

$cards = [
    ['Total complaints', $total, 'bi-clipboard-data', 'primary'],
    ['Pending', $counts['Pending'] ?? 0, 'bi-hourglass-split', 'warning'],
    ['In Progress', $counts['In Progress'] ?? 0, 'bi-tools', 'info'],
    ['Resolved', $counts['Resolved'] ?? 0, 'bi-check-circle', 'success'],
    ['Withdrawn', $counts['Withdrawn'] ?? 0, 'bi-x-circle', 'secondary'],
];

$pageTitle = 'Admin Dashboard';
require __DIR__ . '/../includes/admin_layout_top.php';
?>
<h1 class="h3 mb-4">Admin Dashboard</h1>

<div class="row g-3 mb-4">
    <?php foreach ($cards as [$label, $num, $icon, $colour]): ?>
        <div class="col-6 col-md-4 col-xl">
            <a class="text-decoration-none" href="<?= admin_h($baseUrl) ?>/admin/complaints.php<?= $label !== 'Total complaints' ? '?status=' . urlencode($label) : '' ?>">
                <div class="card h-100 border-<?= $colour ?>">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small"><?= admin_h($label) ?></span>
                            <i class="bi <?= $icon ?> text-<?= $colour ?> fs-4"></i>
                        </div>
                        <div class="display-6 fw-semibold text-body"><?= $num ?></div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Recent complaints</strong>
        <a href="<?= admin_h($baseUrl) ?>/admin/complaints.php" class="small">View all</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>ID</th><th>Title</th><th>Student</th><th>Kolej</th><th>Priority</th><th>Status</th><th>Submitted</th></tr></thead>
            <tbody>
            <?php foreach ($recent as $r): ?>
                <tr>
                    <td>#<?= (int)$r['Complaint_ID'] ?></td>
                    <td><a href="<?= admin_h($baseUrl) ?>/admin/complaint_details.php?id=<?= (int)$r['Complaint_ID'] ?>"><?= admin_h($r['Complaint_title']) ?></a></td>
                    <td><?= admin_h($r['User_full_name']) ?></td>
                    <td><?= admin_h($r['Kolej_name']) ?></td>
                    <td><?= admin_priority_badge($r['Priority_level']) ?></td>
                    <td><?= admin_status_badge($r['Status_name']) ?></td>
                    <td><?= admin_date($r['Complaint_submitted_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$recent): ?><tr><td colspan="7" class="text-center text-muted py-4">No complaints yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../includes/admin_layout_bottom.php'; ?>
