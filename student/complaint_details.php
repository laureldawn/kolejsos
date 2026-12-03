<?php
    //authentication 
    require_once __DIR__ . "/../includes/auth.php";
    require_role("Student");

    $student = current_user();
    $student_id = $student['id'];

    $errors = [];

    $complaint = null;
    $images = [];
    $updates = [];
    $can_edit = false;

    //retrieve complaint id and details
    $complaint_id = $_GET['id'] ?? '';

    //validate complaint id
    if ($complaint_id === '') {
        $errors[] = "Complaint ID is required.";
    } elseif (
        !is_string($complaint_id) ||
        filter_var($complaint_id, FILTER_VALIDATE_INT) === false ||
        (int)$complaint_id <= 0
    ) {
        $errors[] = "Invalid complaint ID.";
    } else {
        $complaint_id = (int)$complaint_id;
    }

    //retrieve complaint details & verify ownership from database
    if (empty($errors)) {

        $stmt = $pdo->prepare(
            "SELECT
                c.Complaint_ID,
                c.Complaint_title,
                c.Complaint_description,
                c.Complaint_location_type,
                c.Complaint_location_detail,
                c.Complaint_submitted_at,
                c.Complaint_updated_at,
                cat.Category_name,
                k.Kolej_name,
                p.Priority_level,
                s.Status_name
            FROM complaints c
            INNER JOIN categories cat
                ON c.Complaint_category_ID = cat.Category_ID
            INNER JOIN kolejs k
                ON c.Complaint_kolej_ID = k.Kolej_ID
            INNER JOIN complaint_priorities p
                ON c.Complaint_priority_ID = p.Priority_ID
            INNER JOIN statuses s
                ON c.Complaint_status_ID = s.Status_ID
            WHERE c.Complaint_ID = ?
                AND c.Complaint_user_ID = ?"
        );

        $stmt->execute([
            $complaint_id,
            $student_id
        ]);

        $complaint = $stmt->fetch();

        //verify complaint exists and belongs to student
        if (!$complaint) {
            $errors[] = "Complaint not found or access denied.";
        }
    }
    
    //retrieve supporting images
    if (empty($errors) && $complaint) {

        //retrieve supporting images
        $stmt = $pdo->prepare(
            "SELECT
                Image_ID,
                Image_file_name,
                Image_file_path,
                Image_mime_type,
                Image_uploaded_at
            FROM complaint_images
            WHERE Image_complaint_ID = ?
            ORDER BY Image_uploaded_at ASC,
                    Image_ID ASC"
        );

        $stmt->execute([$complaint_id]);

        $images = $stmt->fetchAll();

        //retrieve complaint update history
        $stmt = $pdo->prepare(
            "SELECT
                cu.Update_ID,
                cu.Update_remarks,
                cu.Update_created_at,
                s.Status_name,
                p.Priority_level
            FROM complaint_updates cu
            INNER JOIN statuses s
                ON cu.Update_status_ID = s.Status_ID
            INNER JOIN complaint_priorities p
                ON cu.Update_priority_ID = p.Priority_ID
            WHERE cu.Update_complaint_ID = ?
            ORDER BY cu.Update_created_at ASC,
                    cu.Update_ID ASC"
        );

        $stmt->execute([$complaint_id]);

        $updates = $stmt->fetchAll();

        //only pending complaints can be edited or withdrawn
        $can_edit = (
            $complaint['Status_name'] === "Pending"
        );
    }

    //retrieve session-based feedback messages
    $success_message = $_SESSION["success_message"] ?? "";
    $error_message = $_SESSION["error_message"] ?? "";

    //remove messages after retrieval
    unset($_SESSION["success_message"]);
    unset($_SESSION["error_message"]);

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

        <?php elseif ($complaint): ?>
            <br>
            <hr>

            <h2><?= e($complaint['Complaint_title']) ?></h2>

            <p>
                <strong>Complaint ID:</strong>
                <?= (int)$complaint['Complaint_ID'] ?>
            </p>

            <p>
                <strong>Category:</strong>
                <?= e($complaint['Category_name']) ?>
            </p>

            <p>
                <strong>Priority:</strong>
                <?= e($complaint['Priority_level']) ?>
            </p>

            <p>
                <strong>Status:</strong>
                <?= e($complaint['Status_name']) ?>
            </p>

            <p>
                <strong>Date Submitted:</strong>
                <?= e(date(
                    "d/m/Y h:i A",
                    strtotime($complaint['Complaint_submitted_at'])
                )) ?>
            </p>

            <p>
                <strong>Last Updated:</strong>
                <?= e(date(
                    "d/m/Y h:i A",
                    strtotime($complaint['Complaint_updated_at'])
                )) ?>
            </p>   

            <hr>

            <h3>Location Information</h3>

            <p>
                <strong>Residential College (Kolej):</strong>
                <?= e($complaint['Kolej_name']) ?>
            </p>

            <p>
                <strong>Location Type:</strong>
                <?= e($complaint['Complaint_location_type']) ?>
            </p>

            <p>
                <strong>Location Details:</strong>
                <?= e($complaint['Complaint_location_detail']) ?>
            </p>

            <hr>

            <h2>Complaint Description</h2>
            <p>
                <?= nl2br(e($complaint['Complaint_description'])) ?>
            </p>

            <hr>

            <h3>Supporting Evidence</h3>

            <?php if (empty($images)): ?>

                <p>No supporting images were uploaded.</p>

            <?php else: ?>

                <?php foreach ($images as $image): ?>

                    <img
                        src="<?= e($baseUrl . '/' . $image['Image_file_path']) ?>"
                        alt="Supporting evidence for complaint"
                        width="200"
                    >

                <?php endforeach; ?>

            <?php endif; ?>

            <hr>

            <h3>Complaint Update History</h3>

            <table border="1">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Remarks</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($updates)): ?>

                        <tr>
                            <td colspan="4">
                                No complaint updates available.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($updates as $update): ?>

                            <tr>
                                <td>
                                    <?= e(date(
                                        "d/m/Y h:i A",
                                        strtotime($update['Update_created_at'])
                                    )) ?>
                                </td>

                                <td>
                                    <?= e($update['Status_name']) ?>
                                </td>

                                <td>
                                    <?= e($update['Priority_level']) ?>
                                </td>

                                <td>
                                    <?= nl2br(e(
                                        $update['Update_remarks'] ?? "-"
                                    )) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

            <?php if ($can_edit): ?>

                <a href="edit_complaint.php?id=<?= (int)$complaint['Complaint_ID'] ?>">
                    Edit Complaint
                </a>

                <form method="POST"
                    action="withdraw_complaint.php"
                    style="display: inline;"
                    onsubmit="return confirm('Are you sure you want to withdraw this complaint? Once withdrawn, you will not be able to edit it or reverse this action.');">

                    <?= csrf_field() ?>

                    <input type="hidden"
                        name="complaint_id"
                        value="<?= (int)$complaint['Complaint_ID'] ?>">

                    <button type="submit">
                        Withdraw Complaint
                    </button>

                </form>

            <?php endif; ?>

        <?php endif; ?>
    </main>
</div>

<!--footer-->
<?php require_once __DIR__ . "/../includes/footer.php"; ?>