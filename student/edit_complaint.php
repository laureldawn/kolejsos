<?php
    //authentication
    require_once __DIR__ . "/../includes/auth.php";
    require_role("Student");

    $student = current_user();
    $student_id = $student['id'];

    $errors = [];
    $complaint = null;
    $images = [];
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

    //retrieve complaint and verify ownership
    if (empty($errors)) {

        $stmt = $pdo->prepare(
            "SELECT
                c.Complaint_ID,
                c.Complaint_title,
                c.Complaint_description,
                c.Complaint_category_ID,
                c.Complaint_kolej_ID,
                c.Complaint_priority_ID,
                c.Complaint_location_type,
                c.Complaint_location_detail,
                c.Complaint_status_ID,
                s.Status_name
            FROM complaints c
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

        if (!$complaint) {
            $errors[] = "Complaint not found or access denied.";
        } elseif ($complaint['Status_name'] !== "Pending") {
            $errors[] = "Only pending complaints can be edited.";
        } else {
            $can_edit = true;
        }
    }

    if ($can_edit) {

        //retrieve available categories
        $stmt = $pdo->prepare(
            "SELECT Category_ID, Category_name
            FROM categories
            WHERE Category_is_active = 1
                OR Category_ID = ?
            ORDER BY Category_name"
        );

        $stmt->execute([
            $complaint['Complaint_category_ID']
        ]);

        $categories = $stmt->fetchAll();

        //retrieve available kolejs
        $stmt = $pdo->prepare(
            "SELECT Kolej_ID, Kolej_name
            FROM kolejs
            WHERE Kolej_is_active = 1
                OR Kolej_ID = ?
            ORDER BY Kolej_name"
        );

        $stmt->execute([
            $complaint['Complaint_kolej_ID']
        ]);

        $kolejs = $stmt->fetchAll();

        //retrieve available priorities
        $stmt = $pdo->prepare(
            "SELECT Priority_ID, Priority_level
            FROM complaint_priorities
            ORDER BY Priority_ID"
        );

        $stmt->execute();

        $priorities = $stmt->fetchAll();

        //extract valid IDs for server-side validation
        $valid_category_ids = array_map(
            'strval', array_column($categories, 'Category_ID')
        );

        $valid_kolej_ids = array_map(
            'strval', array_column($kolejs, 'Kolej_ID')
        );

        $valid_priority_ids = array_map(
            'strval', array_column($priorities, 'Priority_ID')
        );

        //retrieve existing supporting images
        $stmt = $pdo->prepare(
            "SELECT
                Image_ID,
                Image_file_name,
                Image_file_path
            FROM complaint_images
            WHERE Image_complaint_ID = ?
            ORDER BY Image_uploaded_at ASC,
                    Image_ID ASC"
        );

        $stmt->execute([$complaint_id]);

        $images = $stmt->fetchAll();
    }

    //initialise form values using existing complaint data
    if ($can_edit) {

        $complaint_title = $complaint['Complaint_title'];

        $complaint_category =
            (string)$complaint['Complaint_category_ID'];

        $kolej =
            (string)$complaint['Complaint_kolej_ID'];

        $location_type =
            $complaint['Complaint_location_type'];

        $location_details =
            $complaint['Complaint_location_detail'];

        $complaint_description =
            $complaint['Complaint_description'];

        $priority_id =
            (string)$complaint['Complaint_priority_ID'];
    }

    //retreive form inputs
    if ($_SERVER["REQUEST_METHOD"] === "POST" && $can_edit && empty($errors)) {
        csrf_check();
        //reusable input retrieval function
        function getPostValue($name) {
            $value = $_POST[$name] ?? "";

            return is_string($value) ? trim($value):"";
        }

        $complaint_title = getPostValue("complaint_title");
        $complaint_category = getPostValue("complaint_category");
        $kolej = getPostValue("kolej");
        $location_type = getPostValue("location_type");
        $location_details = getPostValue("location_details");
        $complaint_description = getPostValue("complaint_description");
        $priority_id = getPostValue("priority_id");

        //retrieve images selected for removal
        $remove_images = $_POST["remove_images"] ?? [];

        //extract valid image IDs belonging to the complaint
        $valid_image_ids = array_map(
            'strval', array_column($images, 'Image_ID')
        );

        //validate selected images
        if (!is_array($remove_images)) {
            $errors[] = "Invalid image selection.";
        } else {
            foreach ($remove_images as $image_id) {
                if (!is_string($image_id) ||
                    !in_array($image_id, $valid_image_ids, true)) {

                    $errors[] = "Invalid image selected for removal.";
                    break;
                }
            }
        }

        //validate required fields
        if ($complaint_title === "") {
            $errors[] = "Complaint title is required.";
        }

        if ($complaint_category === "") {
            $errors[] = "Complaint category is required.";
        }

        if ($kolej === "") {
            $errors[] = "Kolej is required.";
        }

        if ($location_type === "") {
            $errors[] = "Location type is required.";
        }

        if ($location_details === "") {
            $errors[] = "Location details are required.";
        }

        if ($complaint_description === "") {
            $errors[] = "Complaint description is required.";
        }

        if ($priority_id === "") {
            $errors[] = "Priority is required.";
        }

        //validate character lengths
        if (mb_strlen($complaint_title) > 100) {
            $errors[] = "Complaint title must not exceed 100 characters.";
        }

        if (mb_strlen($location_details) > 255) {
            $errors[] = "Location details must not exceed 255 characters.";
        }

        //validate category, kolej, priority and location type
        if ($complaint_category !== "" && !in_array($complaint_category, $valid_category_ids, true)) {
            $errors[] = "Invalid complaint category.";
        }

        if ($kolej !== "" && !in_array($kolej, $valid_kolej_ids, true)) {
            $errors[] = "Invalid kolej.";
        }

        if ($priority_id !== "" && !in_array($priority_id, $valid_priority_ids, true)) {
            $errors[] = "Invalid priority.";
        }

        if ($location_type !== "" && !in_array($location_type, ["Room", "Common Area"], true)) {
            $errors[] = "Invalid location type.";
        }

        // Validate uploaded images
        if (isset($_FILES["images"])) {
            $allowed_types = ["image/jpeg", "image/png"];
            $max_size = 5*1024*1024;
            $finfo = new finfo(FILEINFO_MIME_TYPE);

            foreach ($_FILES["images"]["error"] as $i => $error) {
                if($error === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                if($error !== UPLOAD_ERR_OK) {
                    $errors[] = "An image failed to upload.";
                    continue;
                }

                $tmp_name = $_FILES["images"]["tmp_name"][$i];
                $file_size = $_FILES["images"]["size"][$i];
                if (!is_uploaded_file($tmp_name)) {
                    $errors[] = "Invalid uploaded file.";
                    continue;
                }

                $mime_type = $finfo->file($tmp_name);

                if (!in_array($mime_type, $allowed_types, true)) {
                    $errors[] = "We only accept JPEG and PNG images.";
                }

                if ($file_size > $max_size) {
                    $errors[] = "Each image must not exceed 5 MB.";
                }
            }
        }

        if (empty($errors)) {

            $saved_files = [];
            $files_to_delete = [];

            try {

                //start database transaction
                $pdo->beginTransaction();

                $pending_id = get_status_id($pdo, "Pending");

                //lock complaint and recheck ownership and status
                $stmt = $pdo->prepare(
                    "SELECT Complaint_ID
                    FROM complaints
                    WHERE Complaint_ID = ?
                        AND Complaint_user_ID = ?
                        AND Complaint_status_ID = ?
                    FOR UPDATE"
                );

                $stmt->execute([
                    $complaint_id,
                    $student_id,
                    $pending_id
                ]);

                if (!$stmt->fetch()) {

                    $pdo->rollBack();

                    $_SESSION["error_message"] =
                        "This complaint is no longer available for editing.";

                    redirect(
                        "/student/complaint_details.php?id=" . $complaint_id
                    );
                }

                //update existing complaint details
                $stmt = $pdo->prepare(
                    "UPDATE complaints
                    SET
                        Complaint_title = ?,
                        Complaint_category_ID = ?,
                        Complaint_kolej_ID = ?,
                        Complaint_location_type = ?,
                        Complaint_location_detail = ?,
                        Complaint_description = ?,
                        Complaint_priority_ID = ?,
                        Complaint_updated_at = CURRENT_TIMESTAMP
                    WHERE Complaint_ID = ?
                        AND Complaint_user_ID = ?
                        AND Complaint_status_ID = ?"
                );

                $stmt->execute([
                    $complaint_title,
                    (int)$complaint_category,
                    (int)$kolej,
                    $location_type,
                    $location_details,
                    $complaint_description,
                    (int)$priority_id,
                    $complaint_id,
                    $student_id,
                    $pending_id
                ]);

                //remove selected supporting image records
                foreach (array_unique($remove_images) as $image_id) {

                    //retrieve image and recheck complaint association
                    $stmt = $pdo->prepare(
                        "SELECT Image_file_name
                        FROM complaint_images
                        WHERE Image_ID = ?
                            AND Image_complaint_ID = ?
                        FOR UPDATE"
                    );

                    $stmt->execute([
                        (int)$image_id,
                        $complaint_id
                    ]);

                    $image_to_remove = $stmt->fetch();

                    if (!$image_to_remove) {
                        throw new RuntimeException(
                            "Image not found or access denied."
                        );
                    }

                    //delete image metadata from database
                    $stmt = $pdo->prepare(
                        "DELETE FROM complaint_images
                        WHERE Image_ID = ?
                            AND Image_complaint_ID = ?"
                    );

                    $stmt->execute([
                        (int)$image_id,
                        $complaint_id
                    ]);

                    //track physical file for deletion after commit
                    $files_to_delete[] =
                        __DIR__ . "/../uploads/complaints/" .
                        basename($image_to_remove['Image_file_name']);
                }

                //save additional supporting images
                if (isset($_FILES["images"])) {

                    $upload_dir =
                        __DIR__ . "/../uploads/complaints/";

                    foreach ($_FILES["images"]["error"] as $i => $error) {

                        if ($error === UPLOAD_ERR_NO_FILE) {
                            continue;
                        }

                        if ($error !== UPLOAD_ERR_OK) {
                            throw new RuntimeException(
                                "Image upload failed."
                            );
                        }

                        if (!is_dir($upload_dir)) {

                            if (
                                !mkdir($upload_dir, 0755, true) &&
                                !is_dir($upload_dir)
                            ) {
                                throw new RuntimeException(
                                    "Unable to create upload directory."
                                );
                            }
                        }

                        $tmp_name = $_FILES["images"]["tmp_name"][$i];

                        $file_size = $_FILES["images"]["size"][$i];

                        $mime_type = $finfo->file($tmp_name);

                        $extension =
                            $mime_type === "image/jpeg" ? ".jpg" : ".png";

                        $file_name =
                            bin2hex(random_bytes(16)) . $extension;

                        $destination = $upload_dir . $file_name;

                        $file_path =
                            "uploads/complaints/" . $file_name;

                        if (!move_uploaded_file($tmp_name, $destination)) {

                            throw new RuntimeException(
                                "Unable to save uploaded image."
                            );
                        }

                        $saved_files[] = $destination;

                        //insert additional image metadata
                        $stmt = $pdo->prepare(
                            "INSERT INTO complaint_images (
                                Image_complaint_ID,
                                Image_file_name,
                                Image_file_path,
                                Image_mime_type,
                                Image_file_size
                            ) VALUES (?, ?, ?, ?, ?)"
                        );

                        $stmt->execute([
                            $complaint_id,
                            $file_name,
                            $file_path,
                            $mime_type,
                            $file_size
                        ]);
                    }
                }

                //insert complaint modification history
                $stmt = $pdo->prepare(
                    "INSERT INTO complaint_updates (
                        Update_complaint_ID,
                        Update_updated_by,
                        Update_status_ID,
                        Update_priority_ID,
                        Update_remarks
                    ) VALUES (?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $complaint_id,
                    $student_id,
                    $pending_id,
                    (int)$priority_id,
                    "Complaint details updated by student."
                ]);

                //commit transaction
                $pdo->commit();

                } catch (Throwable $e) {

                    //rollback incomplete database operations
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }

                    //remove newly uploaded files
                    foreach ($saved_files as $saved_file) {

                        if (is_file($saved_file)) {

                            if (!unlink($saved_file)) {
                                error_log(
                                    "Unable to remove file: " . $saved_file
                                );
                            }
                        }
                    }

                    //log error for debugging
                    error_log(
                        "Complaint modification failed: " . $e->getMessage()
                    );

                    $errors[] =
                        "Unable to update complaint. Please try again later.";
                }

                //redirect after successful modification
                if (empty($errors)) {

                    //remove physical files after successful commit
                    foreach ($files_to_delete as $file_to_delete) {

                        if (is_file($file_to_delete)) {

                            if (!unlink($file_to_delete)) {
                                error_log(
                                    "Unable to remove file: " . $file_to_delete
                                );
                            }
                        }
                    }

                    $_SESSION["success_message"] =
                        "Complaint updated successfully!";

                    redirect(
                        "/student/complaint_details.php?id=" . $complaint_id
                    );
                }
            }
        }

    //integrate styling and layout
    $pageTitle = "Edit Complaint";
    $layoutRole = "student";
    $baseUrl = BASE_URL;

    require_once __DIR__ . "/../includes/header.php";
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . "/../includes/student_sidebar.php"; ?>

    <main class="dashboard-content student-portal">

        <!-- Page heading -->
        <div class="complaints-page-heading mb-4">

            <div>
                <h1 class="dashboard-title">Edit Complaint</h1>

                <p class="text-muted mb-0">
                    Update your submitted complaint information.
                </p>
            </div>

            <a href="my_complaints.php"
            class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Back to My Complaints
            </a>

        </div>


        <!-- Display validation errors -->
        <?php if (!empty($errors)): ?>

            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

        <?php if ($can_edit): ?>

            <!-- Complaint overview -->
            <section class="complaint-detail-card">

                <div class="edit-complaint-overview">

                    <div>
                        <p class="complaint-reference">
                            Complaint #<?= (int)$complaint_id ?>
                        </p>

                        <h2 class="mb-0">
                            <?= e($complaint['Complaint_title']) ?>
                        </h2>
                    </div>

                    <span class="complaint-label label-pending">
                        <i class="bi bi-clock me-1"></i>
                        Pending
                    </span>

                </div>

            </section>

            <form method="POST" enctype="multipart/form-data" id="editComplaintForm">
                <?= csrf_field() ?>

                <!-- Complaint information -->
                <section class="complaint-detail-card edit-form-card">

                    <h2 class="complaint-section-heading">
                        <i class="bi bi-clipboard"></i>
                        Complaint Information
                    </h2>

                    <div class="mb-4">

                        <label for="complaint_title"
                            class="form-label">
                            Complaint Title
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            class="form-control"
                            id="complaint_title"
                            name="complaint_title"
                            value="<?= e($complaint_title) ?>"
                            maxlength="100"
                            required>

                    </div>

                    <div>

                        <label for="complaint_category"
                            class="form-label">
                            Category
                            <span class="text-danger">*</span>
                        </label>

                        <select class="form-select"
                                id="complaint_category"
                                name="complaint_category"
                                required>

                            <option value="">
                                Select complaint category
                            </option>

                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int)$category['Category_ID'] ?>"
                                    <?= $complaint_category === (string)$category['Category_ID'] ? 'selected' : '' ?>>
                                    <?= e($category['Category_name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>

                    </div>

                </section>

                <!-- Location information -->
                <section class="complaint-detail-card edit-form-card">

                    <h2 class="complaint-section-heading">
                        <i class="bi bi-geo-alt"></i>
                        Location Information
                    </h2>

                    <div class="mb-4">

                        <label for="kolej" class="form-label">
                            Residential College (Kolej)
                            <span class="text-danger">*</span>
                        </label>

                        <select class="form-select"
                                id="kolej"
                                name="kolej"
                                required>

                            <option value="">
                                Select residential college
                            </option>

                            <?php foreach ($kolejs as $kolej_row): ?>
                                <option value="<?= (int)$kolej_row['Kolej_ID'] ?>"
                                    <?= $kolej === (string)$kolej_row['Kolej_ID'] ? 'selected' : '' ?>>
                                    <?= e($kolej_row['Kolej_name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>

                    </div>

                    <!-- Location type -->
                    <fieldset class="mb-4">

                        <legend class="form-label">
                            Location Type
                            <span class="text-danger">*</span>
                        </legend>

                        <div class="row g-3">

                            <div class="col-sm-6">

                                <label class="edit-radio-option">

                                    <input type="radio"
                                        class="form-check-input"
                                        id="location_type1"
                                        name="location_type"
                                        value="Room"
                                        <?= $location_type === 'Room' ? 'checked' : '' ?>
                                        required>

                                    <i class="bi bi-door-open"></i>
                                    Room

                                </label>

                            </div>

                            <div class="col-sm-6">

                                <label class="edit-radio-option">

                                    <input type="radio"
                                        class="form-check-input"
                                        id="location_type2"
                                        name="location_type"
                                        value="Common Area"
                                        <?= $location_type === 'Common Area' ? 'checked' : '' ?>>

                                    <i class="bi bi-building"></i>
                                    Common Area

                                </label>

                            </div>

                        </div>

                    </fieldset>

                    <div>

                        <label for="location_details"
                            class="form-label">
                            Location Details
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            class="form-control"
                            id="location_details"
                            name="location_details"
                            value="<?= e($location_details) ?>"
                            maxlength="255"
                            required>

                    </div>

                </section>

                <!-- Issue details -->
                <section class="complaint-detail-card edit-form-card">

                    <h2 class="complaint-section-heading">
                        <i class="bi bi-file-earmark-text"></i>
                        Issue Details
                    </h2>

                    <div class="mb-4">

                        <label for="complaint_description"
                            class="form-label">
                            Description
                            <span class="text-danger">*</span>
                        </label>

                        <textarea class="form-control"
                                id="complaint_description"
                                name="complaint_description"
                                rows="5"
                                required><?= e($complaint_description) ?></textarea>

                    </div>

                    <!-- Priority -->
                    <fieldset>

                        <legend class="form-label">
                            Priority
                            <span class="text-danger">*</span>
                        </legend>

                        <div class="row g-3">

                            <?php foreach ($priorities as $priority): ?>
                                <?php $level = strtolower($priority['Priority_level']); ?>
                                <div class="col-sm-4">
                                    <label class="edit-radio-option priority-<?= e($level) ?>-option">
                                        <input type="radio" class="form-check-input"
                                            id="priority_<?= (int)$priority['Priority_ID'] ?>"
                                            name="priority_id" value="<?= (int)$priority['Priority_ID'] ?>"
                                            <?= $priority_id === (string)$priority['Priority_ID'] ? 'checked' : '' ?> required>
                                        <?= e($priority['Priority_level']) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>

                        </div>

                    </fieldset>

                </section>

                <!-- Supporting evidence -->
                <section class="complaint-detail-card edit-form-card">

                    <h2 class="complaint-section-heading">
                        <i class="bi bi-image"></i>
                        Supporting Evidence
                    </h2>

                    <p class="form-label">Existing image(s)</p>

                    <?php if (empty($images)): ?>
                        <p class="text-muted">No supporting images were uploaded.</p>
                    <?php else: ?>
                        <div class="complaint-evidence-gallery mb-4">
                            <?php foreach ($images as $image): ?>
                                    <div>
                                        <a href="<?= e($baseUrl . '/handlers/view_image.php?id=' . (int)$image['Image_ID']) ?>" target="_blank" rel="noopener noreferrer" class="complaint-evidence-item">
                                            <img src="<?= e($baseUrl . '/handlers/view_image.php?id=' . (int)$image['Image_ID']) ?>" alt="Existing supporting evidence">
                                            <span><i class="bi bi-arrows-fullscreen me-1"></i> View image</span>
                                        </a>
                                    <div class="form-check mt-2">
                                        <input type="checkbox" class="form-check-input" id="remove_image_<?= (int)$image['Image_ID'] ?>" name="remove_images[]" value="<?= (int)$image['Image_ID'] ?>"
                                            <?= in_array((string)$image['Image_ID'], is_array($remove_images ?? null) ? $remove_images : [], true) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="remove_image_<?= (int)$image['Image_ID'] ?>">Remove image</label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <p class="form-text">Selected images will be removed when you save your changes.</p>
                    <?php endif; ?>

                    <div>

                        <label for="images" class="form-label">
                            Upload additional images (optional)
                        </label>

                        <input type="file"
                            class="form-control"
                            id="images"
                            name="images[]"
                            accept="image/jpeg,image/png"
                            multiple>

                        <div class="form-text mt-2">
                            Accepted formats: JPEG and PNG.
                            Maximum 5 MB per image.
                        </div>

                    </div>

                </section>

                <!-- Form actions -->
                <div class="complaint-detail-actions">

                    <a href="complaint_details.php?id=<?= (int)$complaint_id ?>"
                    class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="bi bi-check-circle me-2"></i>
                        Save Changes

                    </button>

                </div>

            </form>

        <?php elseif (empty($errors)): ?>

            <div class="alert alert-warning">
                You do not have permission to edit this complaint.
            </div>

        <?php endif; ?>

    </main>
</div>

<script>
(() => {
    const form = document.getElementById('editComplaintForm');
    if (!form) return;
    const messages = {
        complaint_title: 'Enter a complaint title.',
        complaint_category: 'Select a category.',
        kolej: 'Select a residential college.',
        location_type: 'Select a location type.',
        location_details: 'Enter location details.',
        complaint_description: 'Enter a description.',
        priority_id: 'Select a priority.'
    };
    function updateFeedback(field) {
        if (!messages[field.name]) return;
        const group = Array.from(form.elements).filter(el => el.name === field.name);
        const invalid = group.some(el => !el.validity.valid);
        const anchor = field.type === 'radio' ? field.closest('fieldset') : field;
        const id = 'edit-feedback-' + field.name;
        let feedback = document.getElementById(id);
        if (!feedback && invalid) {
            feedback = document.createElement('div');
            feedback.id = id;
            feedback.className = 'text-danger small mt-2';
            feedback.setAttribute('aria-live', 'polite');
            anchor.insertAdjacentElement('afterend', feedback);
        }
        if (feedback) feedback.textContent = invalid ? (field.validity.valueMissing ? messages[field.name] : field.validationMessage) : '';
        group.forEach(el => {
            el.classList.toggle('is-invalid', invalid);
            if (invalid) { el.setAttribute('aria-invalid', 'true'); el.setAttribute('aria-describedby', id); }
            else { el.removeAttribute('aria-invalid'); el.removeAttribute('aria-describedby'); }
        });
    }
    form.addEventListener('invalid', event => updateFeedback(event.target), true);
    ['input', 'change'].forEach(type => form.addEventListener(type, event => {
        if (document.getElementById('edit-feedback-' + event.target.name)) updateFeedback(event.target);
    }));
})();
</script>

<!--footer-->
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
