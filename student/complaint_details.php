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

    // Read-only controller: GET id; reads complaints and related tables.
    // Renders the owned complaint or an error; no database writes.
    $labelClass = static function ($value) {
        $classes = ['Pending'=>'pending','In Progress'=>'in-progress','Resolved'=>'resolved','Withdrawn'=>'withdrawn','Low'=>'low','Medium'=>'medium','High'=>'high'];
        return $classes[$value] ?? 'unknown';
    };
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . "/../includes/student_sidebar.php"; ?>

    <main class="dashboard-content student-portal">

        <!-- Page heading -->
        <div class="complaints-page-heading mb-4">

            <div>
                <h1 class="dashboard-title">Complaint Details</h1>

                <p class="text-muted mb-0">
                    View complaint information and track its progress.
                </p>
            </div>

            <a href="my_complaints.php"
            class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Back to My Complaints
            </a>

        </div>

        <?php if ($success_message !== ""): ?>
            <div class="alert alert-success" role="status"><?= e($success_message) ?></div>
        <?php endif; ?>
        <?php if ($error_message !== ""): ?>
            <div class="alert alert-danger" role="alert"><?= e($error_message) ?></div>
        <?php endif; ?>

        <!-- Display validation errors -->
        <?php if (!empty($errors)): ?>

            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>

        <?php elseif ($complaint): ?>

            <!-- Complaint overview -->
            <section class="complaint-detail-card">

                <div class="complaint-detail-heading">

                    <div>
                        <p class="complaint-reference">
                            Complaint #<?= (int)$complaint['Complaint_ID'] ?>
                        </p>

                        <h2><?= e($complaint['Complaint_title']) ?></h2>
                    </div>

                    <div class="complaint-detail-badges">

                        <span class="complaint-label label-<?= e($labelClass($complaint['Status_name'])) ?>">
                            <?= e($complaint['Status_name']) ?>
                        </span>

                        <span class="complaint-label label-<?= e($labelClass($complaint['Priority_level'])) ?>">
                            <?= e($complaint['Priority_level']) ?> Priority
                        </span>

                    </div>

                </div>

                <div class="complaint-detail-grid">

                    <div class="complaint-detail-item">
                        <span>Complaint ID</span>
                        <p>#<?= (int)$complaint['Complaint_ID'] ?></p>
                    </div>

                    <div class="complaint-detail-item">
                        <span>Category</span>
                        <p><?= e($complaint['Category_name']) ?></p>
                    </div>

                    <div class="complaint-detail-item">
                        <span>Date Submitted</span>
                        <p><?= e(date("d/m/Y h:i A", strtotime($complaint['Complaint_submitted_at']))) ?></p>
                    </div>

                    <div class="complaint-detail-item">
                        <span>Last Updated</span>
                        <p><?= e(date("d/m/Y h:i A", strtotime($complaint['Complaint_updated_at']))) ?></p>
                    </div>

                </div>

            </section>

            <!-- Location information -->
            <section class="complaint-detail-card">

                <h2 class="complaint-section-heading">
                    <i class="bi bi-geo-alt"></i>
                    Location Information
                </h2>

                <div class="complaint-detail-grid">

                    <div class="complaint-detail-item">
                        <span>Residential College</span>
                        <p><?= e($complaint['Kolej_name']) ?></p>
                    </div>

                    <div class="complaint-detail-item">
                        <span>Location Type</span>
                        <p><?= e($complaint['Complaint_location_type']) ?></p>
                    </div>

                    <div class="complaint-detail-item">
                        <span>Location Details</span>
                        <p><?= e($complaint['Complaint_location_detail']) ?></p>
                    </div>

                </div>

            </section>

            <!-- Issue description -->
            <section class="complaint-detail-card">

                <h2 class="complaint-section-heading">
                    <i class="bi bi-file-earmark-text"></i>
                    Issue Description
                </h2>

                <p class="complaint-description">
                    <?= nl2br(e($complaint['Complaint_description'])) ?>
                </p>

            </section>

            <!-- Supporting evidence -->
            <section class="complaint-detail-card">

                <h2 class="complaint-section-heading">
                    <i class="bi bi-image"></i>
                    Supporting Evidence
                </h2>

                <?php if (empty($images)): ?>
                    <p class="text-muted">No supporting images were uploaded.</p>
                <?php else: ?>
                    <div class="complaint-evidence-gallery">
                        <?php foreach ($images as $image): ?>
                            <?php $imageUrl = $baseUrl . '/handlers/view_image.php?id=' . (int)$image['Image_ID']; ?>
                            <a href="<?= e($imageUrl) ?>" target="_blank" rel="noopener noreferrer" class="complaint-evidence-item">
                                <img src="<?= e($imageUrl) ?>" alt="Supporting evidence for complaint">
                                <span><i class="bi bi-arrows-fullscreen me-1"></i> View image</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </section>

            <!-- Update history -->
            <section class="complaint-detail-card">

                <h2 class="complaint-section-heading">
                    <i class="bi bi-clock-history"></i>
                    Update History
                </h2>

                <div class="table-responsive">

                    <table class="table complaint-history-table align-middle">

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
                                <tr><td colspan="4">No complaint updates available.</td></tr>
                            <?php else: ?>
                                <?php foreach ($updates as $update): ?>
                                    <tr>
                                        <td><?= e(date("d/m/Y h:i A", strtotime($update['Update_created_at']))) ?></td>
                                        <td><span class="complaint-label label-<?= e($labelClass($update['Status_name'])) ?>"><?= e($update['Status_name']) ?></span></td>
                                        <td><span class="complaint-label label-<?= e($labelClass($update['Priority_level'])) ?>"><?= e($update['Priority_level']) ?></span></td>
                                        <td><?= nl2br(e($update['Update_remarks'] ?? '-')) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>

                    </table>

                </div>

            </section>

            <?php if ($can_edit): ?>
                <div class="complaint-detail-actions">
                    <form method="POST" action="withdraw_complaint.php" onsubmit="return confirm('Are you sure you want to withdraw this complaint? Once withdrawn, you will not be able to edit it or reverse this action.');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="complaint_id" value="<?= (int)$complaint['Complaint_ID'] ?>">
                        <button type="submit" class="btn btn-outline-danger"><i class="bi bi-x-circle me-2"></i> Withdraw Complaint</button>
                    </form>
                    <a href="edit_complaint.php?id=<?= (int)$complaint['Complaint_ID'] ?>" class="btn btn-primary"><i class="bi bi-pencil me-2"></i> Edit Complaint</a>
                </div>
            <?php endif; ?>

        <?php endif; ?>


    </main>
</div>

<!--footer-->


<?php require_once __DIR__ . "/../includes/footer.php"; ?>
