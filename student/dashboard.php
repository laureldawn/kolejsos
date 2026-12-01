<?php
$errors = [];

// Authentication and database connection.

// Retrieve and validate student ID.
// Retrieve student details from database.

// Temporary sample data.
$complaint_summary = [
    'total' => 1,
    'pending' => 1,
    'in_progress' => 0,
    'resolved' => 0,
    'withdrawn' => 0
];

// Retrieve recent complaints from database.
// Sort complaints by submission date in descending order.
// Display feedback when no complaints are found.

// Dashboard presentation.
$pageTitle = "Dashboard";
$layoutRole = "student";

require_once __DIR__ . "/../includes/header.php";
?>

<div class="dashboard-layout">

    <?php require_once __DIR__ . "/../includes/student_sidebar.php"; ?>

    <main class="dashboard-content">

        <h1 class="dashboard-title">Dashboard</h1>

        <!-- Temporary development notice -->
        <div class="alert alert-warning mb-4">
            <strong>Development preview</strong><br>
            This dashboard currently displays sample data.
        </div>

        <!-- Display validation errors -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Welcome banner -->
        <div class="student-welcome-panel mb-4">

            <h2>Welcome!</h2>

            <p>
                Report maintenance issues and track
                the progress of your complaints.
            </p>

            <div class="d-flex flex-wrap gap-2">

                <a href="create_complaint.php"
                   class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>
                    Submit New Complaint
                </a>

                <a href="my_complaints.php"
                   class="btn btn-outline-dark">
                    View My Complaints
                </a>

            </div>
        </div>

        <!-- Complaint statistics -->
        <div class="student-summary-grid mb-4">

            <?php
            $summaryCards = [
                ['total', 'Total Complaints',
                 'bi-clipboard-data', 'summary-total'],

                ['pending', 'Pending',
                 'bi-clock', 'summary-pending'],

                ['in_progress', 'In Progress',
                 'bi-hourglass-split', 'summary-progress'],

                ['resolved', 'Resolved',
                 'bi-check-circle', 'summary-resolved'],

                ['withdrawn', 'Withdrawn',
                 'bi-x-circle', 'summary-withdrawn']
            ];
            ?>

            <?php foreach ($summaryCards as $card): ?>

                <div class="student-summary-card <?= $card[3] ?>">

                    <i class="bi <?= $card[2] ?>"
                       aria-hidden="true"></i>

                    <h3><?= htmlspecialchars($card[1]) ?></h3>

                    <p>
                        <?= (int) $complaint_summary[$card[0]] ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- Recent complaints -->
        <div class="card shadow-sm">

            <div class="card-body p-4">

                <h2 class="mb-4">Recent Complaints</h2>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <!-- Temporary sample complaint -->
                            <tr>
                                <td>Ceiling fan not working</td>

                                <td>
                                    <span class="student-status-pending">
                                        Pending
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-2">

                                        <a href="complaint_details.php?id=1"
                                           class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>

                                        <a href="edit_complaint.php?id=1"
                                           class="btn btn-sm btn-outline-secondary">
                                            Edit
                                        </a>

                                    </div>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <a href="my_complaints.php">
                    View all complaints
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>

            </div>
        </div>

    </main>
</div>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>