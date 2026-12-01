<?php
    //authentication 
    require_once __DIR__ . "/../includes/auth.php";
    require_role("Student");

    $student = current_user();
    $student_id = $student['id'];

    $errors = [];

    //database connection through auth.php

    $complaint_summary = [
        'total' => 1,
        'pending' => 1,
        'in_progress' => 0,
        'resolved' => 0,
        'withdrawn' => 0
    ];

    //retreive recent complaints from database
    //sort complaints by submission date in descending order
    //display feedback when no complaints are found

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

        <h4>Welcome!, <?= e($student['name']) ?>!</h4>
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
                <tr align="center">
                    <th>Title</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <tr align="center">
                    <td>Ceiling fan not working</td>
                    <td>Pending</td>
                    <td>
                        <a href="complaint_details.php?id=1">View</a>
                        <a href="edit_complaint.php?id=1">Edit</a>
                    </td>
                </tr>
            </tbody>

        </table>

        <a href="my_complaints.php">View all complaints</a>

    </main>
</div>

<!--footer-->
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
