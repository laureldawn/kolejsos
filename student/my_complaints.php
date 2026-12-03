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

    //retrieve complaint statuses
    $stmt = $pdo->prepare(
        "SELECT Status_ID, Status_name
        FROM statuses
        ORDER BY Status_ID"
    );
    $stmt->execute();
    $statuses = $stmt->fetchAll();

    //retrieve complaint categories
    $stmt = $pdo->prepare(
        "SELECT Category_ID, Category_name
        FROM categories
        ORDER BY Category_name"
    );
    $stmt->execute();
    $categories = $stmt->fetchAll();

    //retrieve complaint priorities
    $stmt = $pdo->prepare(
        "SELECT Priority_ID, Priority_level
        FROM complaint_priorities
        ORDER BY Priority_ID"
    );
    $stmt->execute();
    $priorities = $stmt->fetchAll();

    //extract valid IDs for server-side validation
    $valid_status_ids = array_map(
        'strval', array_column($statuses, 'Status_ID')
    );

    $valid_category_ids = array_map(
        'strval', array_column($categories, 'Category_ID')
    );

    $valid_priority_ids = array_map(
        'strval', array_column($priorities, 'Priority_ID')
    );

    // validate inputs
    if ($complaint_status !== "" && !in_array($complaint_status, $valid_status_ids, true)) {
        $errors[] = "Invalid complaint status.";
    }

    if ($complaint_category !== "" && !in_array($complaint_category, $valid_category_ids, true)) {
        $errors[] = "Invalid complaint category.";
    }

    if ($priority_id !== "" && !in_array($priority_id, $valid_priority_ids, true)) {
        $errors[] = "Invalid priority.";
    }

    if (mb_strlen($search) > 100) {
        $errors[] = "Search term must not exceed 100 characters.";
    }

    //initialise complaint results
    $complaints = [];

    //retrieve complaints belonging to the logged-in student
    if (empty($errors)) {

        $sql = "SELECT
                    c.Complaint_ID,
                    c.Complaint_title,
                    cat.Category_name,
                    p.Priority_level,
                    s.Status_name,
                    c.Complaint_submitted_at
                FROM complaints c
                INNER JOIN categories cat
                    ON c.Complaint_category_ID = cat.Category_ID
                INNER JOIN complaint_priorities p
                    ON c.Complaint_priority_ID = p.Priority_ID
                INNER JOIN statuses s
                    ON c.Complaint_status_ID = s.Status_ID
                WHERE c.Complaint_user_ID = ?";

        $params = [$student_id];

        //apply search condition
        if ($search !== "") {
            $sql .= " AND c.Complaint_title LIKE ?";
            $params[] = "%" . $search . "%";
        }

        //apply status filter
        if ($complaint_status !== "") {
            $sql .= " AND c.Complaint_status_ID = ?";
            $params[] = (int)$complaint_status;
        }

        //apply category filter
        if ($complaint_category !== "") {
            $sql .= " AND c.Complaint_category_ID = ?";
            $params[] = (int)$complaint_category;
        }

        //apply priority filter
        if ($priority_id !== "") {
            $sql .= " AND c.Complaint_priority_ID = ?";
            $params[] = (int)$priority_id;
        }

        //display newest complaints first
        $sql .= " ORDER BY c.Complaint_submitted_at DESC,
                        c.Complaint_ID DESC";

        //execute prepared statement
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $complaints = $stmt->fetchAll();
    }

    //check whether search or filters are applied
    $filters_applied = (
        $search !== "" ||
        $complaint_status !== "" ||
        $complaint_category !== "" ||
        $priority_id !== ""
    );

    //retrieve session-based confirmation message
    $success_message = $_SESSION["success_message"] ?? "";
    $error_message = $_SESSION["error_message"] ?? "";

    //remove message after retrieval
    unset($_SESSION["success_message"]);
    unset($_SESSION["error_message"]);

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

        <?php if ($success_message !== ""): ?>
            <div class="alert alert-success">
                <?= e($success_message) ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message !== ""): ?>
            <div class="alert alert-danger">
                <?= e($error_message) ?>
            </div>
        <?php endif; ?>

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

                    <?php foreach ($statuses as $status): ?>
                        <option value="<?= (int)$status['Status_ID'] ?>"
                            <?= $complaint_status === (string)$status['Status_ID']
                                ? "selected" : "" ?>>
                            <?= e($status['Status_name']) ?>
                        </option>
                    <?php endforeach; ?>

            </select>

            <label for="complaint_category">Category</label>
            <select id="complaint_category" name="complaint_category">
                <option value="">All categories</option>

                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category['Category_ID'] ?>"
                        <?= $complaint_category === (string)$category['Category_ID']
                            ? "selected" : "" ?>>
                        <?= e($category['Category_name']) ?>
                    </option>
                <?php endforeach; ?>
                
            </select>

            <label for="priority_id">Priority</label>
            <select id="priority_id" name="priority_id">
                <option value="">All priorities</option>

                    <?php foreach ($priorities as $priority): ?>
                        <option value="<?= (int)$priority['Priority_ID'] ?>"
                            <?= $priority_id === (string)$priority['Priority_ID']
                                ? "selected" : "" ?>>
                            <?= e($priority['Priority_level']) ?>
                        </option>
                    <?php endforeach; ?>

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
                <?php if (!empty($errors)): ?>

                    <tr>
                        <td colspan="7">
                            Unable to display complaints. Check your filters.
                        </td>
                    </tr>

                <?php elseif (empty($complaints)): ?>

                    <tr>
                        <td colspan="7">
                            <?= $filters_applied
                                ? "No complaints match your search or filters."
                                : "You have not submitted any complaints yet." ?>
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($complaints as $complaint): ?>

                        <tr>
                            <td>
                                <?= (int)$complaint['Complaint_ID'] ?>
                            </td>

                            <td>
                                <?= e($complaint['Complaint_title']) ?>
                            </td>

                            <td>
                                <?= e($complaint['Category_name']) ?>
                            </td>

                            <td>
                                <?= e($complaint['Priority_level']) ?>
                            </td>

                            <td>
                                <?= e($complaint['Status_name']) ?>
                            </td>

                            <td>
                                <?= e(date(
                                    "d/m/Y",
                                    strtotime($complaint['Complaint_submitted_at'])
                                )) ?>
                            </td>

                            <td>
                                <a href="complaint_details.php?id=<?= (int)$complaint['Complaint_ID'] ?>">
                                    View
                                </a>

                                <?php if ($complaint['Status_name'] === "Pending"): ?>

                                    <a href="edit_complaint.php?id=<?= (int)$complaint['Complaint_ID'] ?>">
                                        Edit
                                    </a>

                                    <form method="POST" action="withdraw_complaint.php"
                                        style="display: inline;"
                                        onsubmit="return confirm('Are you sure you want to withdraw this complaint? Once withdrawn, you will not be able to edit it or reverse this action.');">

                                        <?= csrf_field() ?>

                                        <input type="hidden" name="complaint_id"
                                            value="<?= (int)$complaint['Complaint_ID'] ?>">

                                        <button type="submit">Withdraw</button>

                                    </form>

                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>
            </tbody>

        </table>
    </main> 
</div>

<!--footer-->
<?php require_once __DIR__ . "/../includes/footer.php"; ?>