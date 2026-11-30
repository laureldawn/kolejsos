<?php
// Admin dashboard frontend preview.
// Uses fictional data for layout testing.
// No database or authentication operations.

$pageTitle = 'Admin Dashboard Preview';
$layoutRole = 'admin';
$baseUrl = '/kolejsos';

// Temporary statistics
$stats = [
    ['Total Complaints', 24, 'clipboard-check', 'total'],
    ['Pending', 8, 'clock', 'pending'],
    ['In Progress', 6, 'tools', 'progress'],
    ['Resolved', 10, 'check-circle', 'resolved']
];

// Temporary complaint records
$complaints = [
    [24, 'Faulty ceiling fan', 'Student A',
        'College A', 'Electrical', 'Pending', 'High'],

    [23, 'Leaking bathroom tap', 'Student B',
        'College B', 'Plumbing', 'In Progress', 'Medium'],

    [22, 'Broken study chair', 'Student C',
        'College A', 'Furniture', 'Resolved', 'Low'],

    [21, 'Faulty corridor light', 'Student D',
        'College C', 'Electrical', 'Pending', 'High'],

    [20, 'Damaged cupboard', 'Student E',
        'College B', 'Furniture', 'In Progress', 'Medium']
];

require_once __DIR__ . '/includes/header.php';
?>

<div class="dashboard-layout">

    <?php
    require_once __DIR__ . '/includes/admin_sidebar.php';
    ?>

    <main class="dashboard-content">

        <!-- Preview notice -->
        <div class="alert dashboard-preview-notice">
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            <div><strong>Development preview</strong><br>
                This dashboard currently displays sample data.
            </div>
        </div>

        <!-- Page heading -->
        <h1 class="dashboard-title">
            Admin Dashboard
        </h1>

        <p class="dashboard-subtitle">
            Monitor residential college maintenance complaints.
        </p>

        <!-- Statistics cards -->
        <div class="row g-3 mb-4">

            <?php foreach ($stats as $stat): ?>

                <div class="col-sm-6 col-xl-3">

                    <div class="card stat-card stat-card-<?= htmlspecialchars($stat[3]) ?> h-100">

                        <div class="card-body">

                            <div class="d-flex justify-content-between
                                align-items-center">

                                <div>

                                    <p class="stat-label">
                                        <?= htmlspecialchars($stat[0]) ?>
                                    </p>

                                    <h2 class="stat-number">
                                        <?= (int) $stat[1] ?>
                                    </h2>

                                </div>

                                <div class="stat-icon stat-<?= htmlspecialchars($stat[3]) ?>">

                                    <i class="bi bi-<?= htmlspecialchars($stat[2]) ?>" aria-hidden="true"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- Complaint filters -->
        <div class="card filter-card mb-4">

            <div class="card-header dashboard-card-header">

                <h5 class="mb-0">
                    <i class="bi bi-funnel me-2"></i>
                    Filter Complaints
                </h5>

            </div>

            <div class="card-body">

                <p class="small text-muted mb-3">Find complaints using the search and filter options below.</p>
                <div class="row g-3">

                    <!-- Search -->
                    <div class="col-12">

                        <label for="search"
                            class="form-label">
                            Search Complaints
                        </label>

                        <input type="search"
                            id="search"
                            class="form-control"
                            placeholder="Search complaint title...">

                    </div>

                    <!-- Status filter -->
                    <div class="col-md-6 col-xl-3">

                        <label for="statusFilter"
                            class="form-label">
                            Status
                        </label>

                        <select id="statusFilter"
                            class="form-select">

                            <option value="">All Statuses</option>
                            <option>Pending</option>
                            <option>In Progress</option>
                            <option>Resolved</option>
                            <option>Withdrawn</option>

                        </select>

                    </div>

                    <!-- Category filter -->
                    <div class="col-md-6 col-xl-3">

                        <label for="categoryFilter"
                            class="form-label">
                            Category
                        </label>

                        <select id="categoryFilter"
                            class="form-select">

                            <option value="">All Categories</option>
                            <option>Electrical</option>
                            <option>Plumbing</option>
                            <option>Furniture</option>
                            <option>Facilities</option>

                        </select>

                    </div>

                    <!-- College filter -->
                    <div class="col-md-6 col-xl-3">

                        <label for="collegeFilter"
                            class="form-label">
                            Residential College
                        </label>

                        <select id="collegeFilter"
                            class="form-select">

                            <option value="">All Colleges</option>
                            <option>College A</option>
                            <option>College B</option>
                            <option>College C</option>

                        </select>

                    </div>

                    <!-- Priority filter -->
                    <div class="col-md-6 col-xl-3">

                        <label for="priorityFilter"
                            class="form-label">
                            Priority
                        </label>

                        <select id="priorityFilter"
                            class="form-select">

                            <option value="">All Priorities</option>
                            <option>Low</option>
                            <option>Medium</option>
                            <option>High</option>

                        </select>

                    </div>

                    <div class="col-12">

                        <button type="button"
                            id="applyFilters"
                            class="btn btn-primary">

                            <i class="bi bi-search me-2"></i>
                            Apply Filters

                        </button>

                        <button type="button"
                            id="resetFilters"
                            class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-counterclockwise me-2" aria-hidden="true"></i>
                            Reset

                        </button>

                        <p id="filterMessage"
                            class="small text-muted mt-2 mb-0"
                            role="status"
                            aria-live="polite">

                            Showing 5 complaints.

                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- Recent complaints table -->
        <div class="card">

            <div class="card-header dashboard-card-header">

                <h5 class="mb-0">
                    Recent Complaints
                </h5>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle
                        dashboard-table">

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Complaint</th>
                                <th>Student</th>
                                <th>College</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody id="complaintTableBody">

                            <?php foreach ($complaints as $complaint): ?>

                                <?php
                                $statusClass = strtolower(
                                    str_replace(' ', '-', $complaint[5])
                                );

                                $priorityClass = strtolower(
                                    $complaint[6]
                                );
                                ?>

                                <tr>

                                    <td>
                                        #<?= (int) $complaint[0] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($complaint[1]) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($complaint[2]) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($complaint[3]) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($complaint[4]) ?>
                                    </td>

                                    <td>

                                        <span class="status-badge status-<?= htmlspecialchars($statusClass) ?>">

                                            <?= htmlspecialchars($complaint[5]) ?>

                                        </span>

                                    </td>

                                    <td>

                                        <span class="priority-badge priority-<?= htmlspecialchars($priorityClass) ?>">

                                            <?= htmlspecialchars($complaint[6]) ?>

                                        </span>

                                    </td>

                                    <td>

                                        <button type="button"
                                            class="btn btn-outline-primary btn-sm"
                                            disabled>

                                            View

                                        </button>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </main>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>