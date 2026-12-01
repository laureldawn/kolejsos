<?php
    //authentication 
    require_once __DIR__ . "/../includes/auth.php";
    require_role("Student");

    $student = current_user();
    $student_id = $student['id'];

    $errors = [];

    //database connection through auth.php

    //retrieve complaint id and details
    $complaint_id = $_GET['id'] ?? '';

    //validate complaint id
    if ($complaint_id === '') {
        $errors[] = "Complaint ID is required.";
    } elseif (filter_var($complaint_id, FILTER_VALIDATE_INT) === false || (int)$complaint_id <= 0) {
        $errors[] = "Invalid complaint ID.";
    } else {
        $complaint_id = (int)$complaint_id;
    }

    //retrieve complaint details from database
    //verify complaint ownership (ensure the logged-in student has access to view the complaint)
    //display feedback when complaint is not found 
    //retrieve supporting images
    //retrieve update history
    //check if complaint status is pending to allow edit or withdraw options

    //integrate styling and layout
    $pageTitle = "Complaint Details";
    $layoutRole = "student";
    $baseUrl = BASE_URL;

    require_once __DIR__ . "/../includes/header.php";
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . "/../includes/student_sidebar.php"; ?>

    <main class="dashboard-content">
        <h1 class = "dashboard-title">Complaint Details</h1>

        <a href="my_complaints.php">Back to My Complaints</a>

        <!--display validation errors-->
        <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <div><?= e($error) ?></div>
                    <?php endforeach; ?>
                </div>
        <?php else: ?>
            <br>
            <hr>

            <h2>Ceiling fan not working</h2>
            <p><strong>Complaint ID:</strong> 1</p>
            <p><strong>Category:</strong> Electrical</p>
            <p><strong>Priority:</strong> High</p>
            <p><strong>Status:</strong> Pending</p>
            <p><strong>Date Submitted:</strong> 28/11/2026</p>
            <p><strong>Last Updated:</strong> 28/11/2026</p>    

            <hr>

            <h2>Location Information</h2>
            <p><strong>Residential College:</strong> Kolej Allamanda</p>
            <p><strong>Location Type:</strong> Room</p>
            <p><strong>Location Details:</strong> K4/B/1/1A</p>

            <hr>

            <h2>Issue Description</h2>
            <p>The ceiling fan in my room is not working even after turning on and off the switch. But the lights are working.</p>

            <hr>

            <h2>Supporting Evidence</h2>
            <img src="sample_fanrosak.jpeg" alt="Ceiling fan not working" width="200">

            <hr>
            <h2>Update History</h2>
            <table border="1">
                <thead>
                    <tr align="center">
                        <th>Date</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Remarks</th>
                    </tr>
                </thead>

                <tbody>
                    <tr align="center">
                        <td>28/11/2026</td>
                        <td>Pending</td>
                        <td>High</td>
                        <td>Complaint Submitted</td>
                    </tr>
                </tbody>

            </table>

            <a href="edit_complaint.php?id=1">Edit</a>
            <button type="button">Withdraw</button>

        <?php endif; ?>
    </main>
</div>

<!--footer-->
<?php require_once __DIR__ . "/../includes/footer.php"; ?>