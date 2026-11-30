
<?php
// Admin navigation component.
// The calling page must verify the administrator's session and role.

$baseUrl = $baseUrl ?? '/kolejsos';
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>

<aside class="dashboard-sidebar">

    <div class="sidebar-heading">

        <i class="bi bi-shield-check me-2"></i>
        Admin Portal

    </div>

    <div class="sidebar-menu-label">
        MANAGEMENT
    </div>

    <nav class="sidebar-nav" aria-label="Admin navigation">

        <a href="<?= htmlspecialchars($baseUrl) ?>/admin/dashboard.php"
            class="sidebar-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">

            <i class="bi bi-grid"></i>
            Dashboard

        </a>

        <a href="<?= htmlspecialchars($baseUrl) ?>/admin/complaints.php"
            class="sidebar-link <?= $currentPage === 'complaints.php' ? 'active' : '' ?>">

            <i class="bi bi-clipboard-list"></i>
            All Complaints

        </a>

        <a href="<?= htmlspecialchars($baseUrl) ?>/admin/categories.php"
            class="sidebar-link <?= $currentPage === 'categories.php' ? 'active' : '' ?>">

            <i class="bi bi-tags"></i>
            Manage Categories

        </a>

    </nav>

</aside>
