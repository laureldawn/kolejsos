<?php
    //authentication
    require_once __DIR__ . "/../includes/auth.php";
    require_role("Student");

    $student = current_user();
    $student_id = $student['id'];

    $errors = [];

    $complaint_summary = [
        'total' => 0,
        'pending' => 0,
        'in_progress' => 0,
        'resolved' => 0,
        'withdrawn' => 0
    ];

    $recent_complaints = [];

    //retrieve complaint counts grouped by status
    $stmt = $pdo->prepare(
        "SELECT
            s.Status_name,
            COUNT(*) AS complaint_count
        FROM complaints c
        INNER JOIN statuses s
            ON c.Complaint_status_ID = s.Status_ID
        WHERE c.Complaint_user_ID = ?
        GROUP BY s.Status_name"
    );

    $stmt->execute([$student_id]);

    $summary_rows = $stmt->fetchAll();

    //map database status names to summary array keys
    $status_map = [
        'Pending' => 'pending',
        'In Progress' => 'in_progress',
        'Resolved' => 'resolved',
        'Withdrawn' => 'withdrawn'
    ];

    //populate complaint summary
    foreach ($summary_rows as $row) {

        $status = $row['Status_name'];
        $count = (int)$row['complaint_count'];

        $complaint_summary['total'] += $count;

        if (isset($status_map[$status])) {

            $key = $status_map[$status];

            $complaint_summary[$key] = $count;
        }
    }

    //retrieve five most recent complaints
    $stmt = $pdo->prepare(
        "SELECT
            c.Complaint_ID,
            c.Complaint_title,
            s.Status_name
        FROM complaints c
        INNER JOIN statuses s
            ON c.Complaint_status_ID = s.Status_ID
        WHERE c.Complaint_user_ID = ?
        ORDER BY c.Complaint_submitted_at DESC,
                c.Complaint_ID DESC
        LIMIT 5"
    );

    $stmt->execute([$student_id]);

    $recent_complaints = $stmt->fetchAll();

    //integrate styling and layout
    $pageTitle = "Dashboard";
    $layoutRole = "student";
    $baseUrl = BASE_URL;

    require_once __DIR__ . "/../includes/header.php";
?>

<div class="dashboard-layout">

    <?php require_once __DIR__ . "/../includes/student_sidebar.php"; ?>

    <main class="dashboard-content student-portal">

        <h1 class="dashboard-title">Dashboard</h1>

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

            <h2>Welcome, <?= e($student['name']) ?>!</h2>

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

                            <?php if (empty($recent_complaints)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4">
                                        You have not submitted any complaints yet.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_complaints as $complaint): ?>
                                    <tr>
                                        <td><?= e($complaint['Complaint_title']) ?></td>
                                        <td>
                                            <?php
                                            $statusClasses = [
                                                'Pending' => 'complaint-label label-pending',
                                                'In Progress' => 'complaint-label label-in-progress',
                                                'Resolved' => 'complaint-label label-resolved',
                                                'Withdrawn' => 'complaint-label label-withdrawn'
                                            ];
                                            $statusClass = $statusClasses[$complaint['Status_name']] ?? 'status-badge';
                                            ?>
                                            <span class="<?= e($statusClass) ?>">
                                                <?= e($complaint['Status_name']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                <a href="complaint_details.php?id=<?= (int)$complaint['Complaint_ID'] ?>"
                                                   class="btn btn-sm btn-outline-primary">View</a>
                                                <?php if ($complaint['Status_name'] === 'Pending'): ?>
                                                    <a href="edit_complaint.php?id=<?= (int)$complaint['Complaint_ID'] ?>"
                                                       class="btn btn-sm btn-outline-secondary">Edit</a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>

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
