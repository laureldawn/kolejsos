
<?php
// Student navigation component.
// The calling page must verify the student's session and role.

$baseUrl = $baseUrl ?? '/kolejsos';
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>

<aside class="dashboard-sidebar">

    <div class="sidebar-heading">

        <i class="bi bi-person-circle me-2"></i>
        Student Portal

    </div>

    <div class="sidebar-menu-label">
        MAIN MENU
    </div>

    <nav class="sidebar-nav" aria-label="Student navigation">

        <a href="<?= htmlspecialchars($baseUrl) ?>/student/dashboard.php"
            class="sidebar-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">

            <i class="bi bi-grid"></i>
            Dashboard

        </a>

        <a href="<?= htmlspecialchars($baseUrl) ?>/student/create_complaint.php"
            class="sidebar-link <?= $currentPage === 'create_complaint.php' ? 'active' : '' ?>">

            <i class="bi bi-plus-circle"></i>
            Submit Complaint

        </a>

        <a href="<?= htmlspecialchars($baseUrl) ?>/student/my_complaints.php"
            class="sidebar-link <?= $currentPage === 'my_complaints.php' ? 'active' : '' ?>">

            <i class="bi bi-clipboard-list"></i>
            My Complaints

        </a>

    </nav>

</aside>
