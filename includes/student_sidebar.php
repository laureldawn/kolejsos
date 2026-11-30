<?php
// Navigation presentation only. Calling pages must enforce session and role checks.
$baseUrl = rtrim($baseUrl ?? '/kolejsos', '/');
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$sidebarItems = [
    ['dashboard.php', 'grid', 'Dashboard'],
    ['create_complaint.php', 'plus-circle', 'Submit Complaint'],
    ['my_complaints.php', 'clipboard-check', 'My Complaints'],
];
?>
<aside class="dashboard-sidebar" id="portalSidebar" aria-label="Student sidebar">
    <div class="sidebar-heading">
        <i class="bi bi-person-circle" aria-hidden="true"></i>
        <div><span>Student Portal</span><small>Student workspace</small></div>
    </div>
    <div class="sidebar-menu">
        <div class="sidebar-menu-label">MAIN MENU</div>
        <nav class="sidebar-nav" aria-label="Student navigation">
            <?php foreach ($sidebarItems as [$page, $icon, $label]):
                $active = $currentPage === $page || ($page === 'dashboard.php' && $currentPage === 'student_dashboard_preview.php');
                $href = $baseUrl . '/student/' . $page;
                if ($page === 'dashboard.php' && $currentPage === 'student_dashboard_preview.php') {
                    $href = $baseUrl . '/student_dashboard_preview.php';
                }
            ?>
                <a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"
                    title="<?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>"
                    aria-label="<?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>"
                    class="sidebar-link<?= $active ? ' active' : '' ?>"<?= $active ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-<?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
                    <span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-signature">KOLEJSOS · UNIMAS</div>
    </div>
</aside>
