<?php
// Navigation presentation only. Calling pages must enforce session and role checks.
$baseUrl = rtrim($baseUrl ?? '/kolejsos', '/');
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$sidebarItems = [
    ['dashboard.php', 'grid', 'Dashboard'],
    ['complaints.php', 'clipboard-check', 'All Complaints'],
    ['categories.php', 'tags', 'Manage Categories'],
];
?>
<aside class="dashboard-sidebar" id="portalSidebar" aria-label="Admin sidebar">
    <div class="sidebar-heading">
        <i class="bi bi-shield-check" aria-hidden="true"></i>
        <div><span>Admin Portal</span><small>Admin workspace</small></div>
    </div>
    <div class="sidebar-menu">
        <div class="sidebar-menu-label">MANAGEMENT</div>
        <nav class="sidebar-nav" aria-label="Admin navigation">
            <?php foreach ($sidebarItems as [$page, $icon, $label]):
                $active = $currentPage === $page || ($page === 'dashboard.php' && $currentPage === 'admin_dashboard_preview.php');
                $href = $baseUrl . '/admin/' . $page;
                if ($page === 'dashboard.php' && $currentPage === 'admin_dashboard_preview.php') {
                    $href = $baseUrl . '/admin_dashboard_preview.php';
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
