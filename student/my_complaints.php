<?php
    //authentication 
    require_once __DIR__ . "/../includes/auth.php";
    require_role("Student");

    $student = current_user();
    $student_id = $student['id'];

    $errors = [];

    //database connection through auth.php

    //search and filter processing
    function getGetValue($name) {
        $value = $_GET[$name] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    $search = getGetValue('search');
    $complaint_status = getGetValue('complaint_status');
    $complaint_category = getGetValue('complaint_category');
    $priority_id = getGetValue('priority_id');

    // validate inputs
    if ($complaint_status !== "" && !in_array($complaint_status, ["1", "2", "3", "4"], true)) {
        $errors[] = "Invalid complaint status.";
    }
    if ($complaint_category !== "" && !in_array($complaint_category, ["1", "2", "3"], true)) {
        $errors[] = "Invalid complaint category.";
    }
    if ($priority_id !== "" && !in_array($priority_id, ["1", "2", "3"], true)) {
        $errors[] = "Invalid priority.";
    }

    //validate search input 
    if (mb_strlen($search) > 100) {
        $errors[] = "Search term must not exceed 100 characters.";
    }

    //retrieve complaints from database  
    //apply search and filter criteria to the query
    //display feedback when no complaints match the search or filter criteria

    //integrate styling and layout
    $pageTitle = "My Complaints";
    $layoutRole = "student";
    $baseUrl = BASE_URL;

    require_once __DIR__ . "/../includes/header.php";
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . "/../includes/student_sidebar.php"; ?>

    <main class="dashboard-content">
        <h1 class = "dashboard-title">My Complaints</h1>

        <!--display validation errors-->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <a href="create_complaint.php">+ Submit New Complaint</a>

        <hr>

        <form method="GET">
            <label for="search">Search Complaints</label> <br>
            <input id="search" name="search" type="search" placeholder="Search by complaint title..." maxlength="100" value="<?= e($search) ?>">
            <br>
            <label for="complaint_status">Status</label>
            <select id="complaint_status" name="complaint_status">
                <option value="">All statuses</option>
                <option value="1" <?= $complaint_status === "1" ? "selected" : "" ?>>Pending</option>
                <option value="2" <?= $complaint_status === "2" ? "selected" : "" ?>>In Progress</option>
                <option value="3" <?= $complaint_status === "3" ? "selected" : "" ?>>Resolved</option>
                <option value="4" <?= $complaint_status === "4" ? "selected" : "" ?>>Withdrawn</option>
            </select>

            <label for="complaint_category">Category</label>
            <select id="complaint_category" name="complaint_category">
                <option value="">All categories</option>
                <option value="1" <?= $complaint_category === "1" ? "selected" : "" ?>>Electrical</option>
                <option value="2" <?= $complaint_category === "2" ? "selected" : "" ?>>Plumbing</option>
                <option value="3" <?= $complaint_category === "3" ? "selected" : "" ?>>Furniture</option>
            </select>

            <label for="priority_id">Priority</label>
            <select id="priority_id" name="priority_id">
                <option value="">All priorities</option>
                <option value="1" <?= $priority_id === "1" ? "selected" : "" ?>>Low</option>
                <option value="2" <?= $priority_id === "2" ? "selected" : "" ?>>Medium</option>
                <option value="3" <?= $priority_id === "3" ? "selected" : "" ?>>High</option>
            </select>
        
            <button type="submit">Filter</button>
            <a href="my_complaints.php">Reset</a>

        </form> 

        <hr>

        <table border="1">
            <thead>
                <tr align="center">
                    <th>Complaint ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Date Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <tr align="center">
                    <td>1</td>
                    <td align="left">Ceiling fan not working</td>
                    <td>Electrical</td>
                    <td>High</td>
                    <td>Pending</td>
                    <td>28/11/2026</td>
                    <td>
                        <a href="complaint_details.php?id=1">View</a>
                        <a href="edit_complaint.php?id=1">Edit</a>
                        <button type="button">Withdraw</button>
                    </td>
                </tr>
            </tbody>

        </table>
    </main> 
</div>

<!--footer-->
<?php require_once __DIR__ . "/../includes/footer.php"; ?>