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

    <main class="dashboard-content">

        <h1 class="dashboard-title">Dashboard</h1>

        <!--display validation errors-->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h4>Welcome, <?= e($student['name']) ?>!</h4>        
        <hr>
        <div class="complaint_summary">
            <div class="dashboard_card">
                <h3>Total Complaints</h3>
                <p><?= $complaint_summary['total'] ?></p>
            </div>

            <div class="dashboard_card">
                <h3>Pending</h3>
                <p><?= $complaint_summary['pending'] ?></p>
            </div>

            <div class="dashboard_card">
                <h3>In Progress</h3>
                <p><?= $complaint_summary['in_progress'] ?></p>
            </div>

            <div class="dashboard_card">
                <h3>Resolved</h3>
                <p><?= $complaint_summary['resolved'] ?></p>
            </div>

            <div class="dashboard_card">
                <h3>Withdrawn</h3>
                <p><?= $complaint_summary['withdrawn'] ?></p>
            </div>
        </div>

        <a href="create_complaint.php">+ Submit New Complaint</a>
        <a href="my_complaints.php">View My Complaints</a>

        <hr>

        <h2>Recent Complaints</h2>

        <table border="1">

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
                        <td colspan="3">
                            You have not submitted any complaints yet.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($recent_complaints as $complaint): ?>

                        <tr>

                            <td>
                                <?= e($complaint['Complaint_title']) ?>
                            </td>

                            <td>
                                <?= e($complaint['Status_name']) ?>
                            </td>

                            <td>

                                <a href="complaint_details.php?id=<?= (int)$complaint['Complaint_ID'] ?>">
                                    View
                                </a>

                                <?php if ($complaint['Status_name'] === "Pending"): ?>

                                    <a href="edit_complaint.php?id=<?= (int)$complaint['Complaint_ID'] ?>">
                                        Edit
                                    </a>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

        <a href="my_complaints.php">View All Complaints</a>

    </main>
</div>

<!--footer-->
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
