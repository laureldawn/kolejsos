<?php
// Student dashboard frontend preview.
// Uses fictional data for layout testing.
// No database or authentication operations.

$pageTitle = 'Student Dashboard Preview';
$layoutRole = 'student';
$baseUrl = '/kolejsos';

// Temporary statistics
$stats = [
    ['Total Complaints', 5, 'clipboard-check', 'total'],
    ['Pending', 2, 'clock', 'pending'],
    ['In Progress', 1, 'tools', 'progress'],
    ['Resolved', 2, 'check-circle', 'resolved']
];

// Temporary complaint records
$complaints = [
    [5, 'Faulty ceiling fan', 'Electrical',
        'Pending', '2026-11-30'],

    [4, 'Leaking bathroom tap', 'Plumbing',
        'In Progress', '2026-11-29'],

    [3, 'Broken study chair', 'Furniture',
        'Resolved', '2026-11-28'],

    [2, 'Faulty room light', 'Electrical',
        'Pending', '2026-11-27'],

    [1, 'Damaged cupboard', 'Furniture',
        'Resolved', '2026-11-26']
];

require_once __DIR__ . '/includes/header.php';
?>

<div class="dashboard-layout">

    <?php
    require_once __DIR__ . '/includes/student_sidebar.php';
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
            Student Dashboard
        </h1>

        <p class="dashboard-subtitle">
            Welcome back, Student!
        </p>

        <!-- Welcome banner -->
        <div class="dashboard-banner mb-4">

            <p class="dashboard-banner-kicker">Your college. Your community.</p>
            <h3>Have a maintenance issue?</h3>

            <p>
                Report a problem in your residential college and track its progress in one place.
            </p>

            <button class="btn btn-primary"
                type="button" disabled>

                <i class="bi bi-plus-circle me-2"></i>
                Submit Complaint

            </button>

        </div>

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

        <!-- Recent complaints -->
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
                                <th>Category</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($complaints as $complaint): ?>

                                <?php
                                $statusClass = strtolower(
                                    str_replace(' ', '-', $complaint[3])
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

                                        <span class="status-badge status-<?= htmlspecialchars($statusClass) ?>">

                                            <?= htmlspecialchars($complaint[3]) ?>

                                        </span>

                                    </td>

                                    <td>
                                        <?= htmlspecialchars($complaint[4]) ?>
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