<?php
    //authentication
    require_once __DIR__ . "/../includes/auth.php";
    require_role("Student");

    $student = current_user();
    $student_id = $student['id'];

    $errors = [];

    //database connection through auth.php

    //reusable input retrieval function
    function getPostValue($name) {
        $value = $_POST[$name] ?? "";

        return is_string($value) ? trim($value):"";
    }

    //retrieve active complaint categories
    $stmt = $pdo->prepare(
        "SELECT Category_ID, Category_name
        FROM categories
        WHERE Category_is_active = 1
        ORDER BY Category_name"
    );
    $stmt->execute();
    $categories = $stmt->fetchAll();

    //retrieve active kolej
    $stmt = $pdo->prepare(
        "SELECT Kolej_ID, Kolej_name
        FROM kolejs
        WHERE Kolej_is_active = 1
        ORDER BY Kolej_name"
    );
    $stmt->execute();
    $kolejs = $stmt->fetchAll();

    //retrieve complaint priorities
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

    // Input: POST complaint fields and optional images; writes complaints, complaint_images and complaint_updates.
    // Response: redirect to My Complaints on success, or render validation errors.
    //retrieve form inputs
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        csrf_check();

        $complaint_title = getPostValue("complaint_title");
        $complaint_category = getPostValue("complaint_category");
        $kolej = getPostValue("kolej");
        $location_type = getPostValue("location_type");
        $location_details = getPostValue("location_details");
        $complaint_description = getPostValue("complaint_description");
        $priority_id = getPostValue("priority_id");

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

        //check validation results
        if (empty($errors)) {

            //track saved images
            $saved_files = [];

            try {
                //start database transaction
                $pdo->beginTransaction();

                //retrieve pending status ID
                $pending_id = get_status_id($pdo, "Pending");

                //insert new complaint
                $stmt = $pdo->prepare(
                    "INSERT INTO complaints (
                        Complaint_user_ID,
                        Complaint_kolej_ID,
                        Complaint_category_ID,
                        Complaint_status_ID,
                        Complaint_priority_ID,
                        Complaint_title,
                        Complaint_description,
                        Complaint_location_type,
                        Complaint_location_detail
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $student_id,
                    (int)$kolej,
                    (int)$complaint_category,
                    $pending_id,
                    (int)$priority_id,
                    $complaint_title,
                    $complaint_description,
                    $location_type,
                    $location_details
                ]);

                //retrieve the last inserted complaint ID
                $complaint_id = (int)$pdo->lastInsertId();

                //save uploaded images and insert metadata into database
                if (isset($_FILES["images"])) {

                    $upload_dir = __DIR__ . "/../uploads/complaints/";

                    foreach ($_FILES["images"]["error"] as $i => $error) {

                        //skip empty file inputs
                        if ($error === UPLOAD_ERR_NO_FILE) {
                            continue;
                        }

                        if ($error !== UPLOAD_ERR_OK) {
                            throw new RuntimeException("Image upload failed.");
                        }

                        //create upload directory if it does not exist
                        if (!is_dir($upload_dir)) {
                            if (!mkdir($upload_dir, 0755, true) &&
                                !is_dir($upload_dir)) {
                                throw new RuntimeException(
                                    "Unable to create upload directory."
                                );
                            }
                        }

                        //retrieve validated image information
                        $tmp_name = $_FILES["images"]["tmp_name"][$i];
                        $file_size = $_FILES["images"]["size"][$i];
                        $mime_type = $finfo->file($tmp_name);

                        //generate a unique filename
                        $extension = $mime_type === "image/jpeg"
                            ? ".jpg" : ".png";

                        $file_name = bin2hex(random_bytes(16)) . $extension;

                        $destination = $upload_dir . $file_name;
                        $file_path = "uploads/complaints/" . $file_name;

                        //move image into permanent storage
                        if (!move_uploaded_file($tmp_name, $destination)) {
                            throw new RuntimeException(
                                "Unable to save uploaded image."
                            );
                        }

                        //record saved file for potential cleanup
                        $saved_files[] = $destination;

                        //insert image metadata into database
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

                //insert initial complaint history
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
                    "Complaint submitted."
                ]);

                //commit transaction
                $pdo->commit();

                //store submission confirmation
                $_SESSION["success_message"] = "Complaint submitted successfully!";

                //redirect student
                redirect("/student/my_complaints.php");

            } catch (Throwable $e) {
                //rollback incomplete database operations
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                //remove physically saved images
                foreach ($saved_files as $saved_file) {
                    if (is_file($saved_file)) {
                        if (!unlink($saved_file)) {
                            error_log("Unable to remove file: " . $saved_file);
                        }
                    }
                }

                //log error for debugging
                error_log("Complaint submission failed: " . $e->getMessage());

                //display safe error message
                $errors[] = "Unable to submit complaint. Please try again later.";
            }
        }
    }

    //integrate styling and layout
    $pageTitle = "Submit Complaint";
    $layoutRole = "student";
    $baseUrl = BASE_URL;

    require_once __DIR__ . "/../includes/header.php";
?>

    <div class="dashboard-layout">
        <?php require_once __DIR__ . "/../includes/student_sidebar.php"; ?>

        <main class="dashboard-content student-portal">

            <h1 class="dashboard-title">Submit Complaint</h1>
            <p class="text-muted mb-4">
                Provide details about the maintenance issue
                in your residential college.
            </p>

<!--display validation errors and success message-->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <div><?= htmlspecialchars($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

<form method="POST"
                enctype="multipart/form-data"
                class="complaint-form" id="createComplaintForm">
                <?= csrf_field() ?>

                <!-- Complaint Information -->
                <section class="complaint-form-card">

                    <h2>
                        <i class="bi bi-clipboard-list"></i>
                        Complaint Information
                    </h2>

                    <div class="mb-4">
                        <label for="complaint_title" class="form-label">
                            Complaint Title *
                        </label>

                        <input type="text"
                            class="form-control"
                            id="complaint_title"
                            name="complaint_title"
                            value="<?= e($complaint_title ?? "") ?>"
                            placeholder="E.g.: Ceiling fan not working"
                            maxlength="100"
                            required>
                    </div>

                    <div>
                        <label for="complaint_category" class="form-label">
                            Category *
                        </label>

                        <select class="form-select"
                                id="complaint_category"
                                name="complaint_category"
                                required>

                            <option value="">Select complaint category</option>
                            <?php foreach ($categories as $row): ?>
                                <option value="<?= (int)$row['Category_ID'] ?>" <?= ($complaint_category ?? "") === (string)$row['Category_ID'] ? "selected" : "" ?>><?= e($row['Category_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </section>

                <!-- Location Information -->
                <section class="complaint-form-card">

                    <h2>
                        <i class="bi bi-geo-alt"></i>
                        Location Information
                    </h2>

                    <div class="mb-4">

                        <label for="kolej" class="form-label">
                            Residential College (Kolej) *
                        </label>

                        <select class="form-select"
                                id="kolej"
                                name="kolej"
                                required>

                            <option value="">Select residential college</option>
                            <?php foreach ($kolejs as $row): ?>
                                <option value="<?= (int)$row['Kolej_ID'] ?>" <?= ($kolej ?? "") === (string)$row['Kolej_ID'] ? "selected" : "" ?>><?= e($row['Kolej_name']) ?></option>
                            <?php endforeach; ?>
                        </select>

                    </div>

                    <fieldset class="mb-4">

                        <legend class="form-label">Location Type *</legend>

                        <div class="d-flex flex-wrap gap-4">

                            <div class="form-check">
                                <input class="form-check-input"
                                    type="radio"
                                    id="location_type1"
                                    name="location_type"
                                    value="Room" <?= ($location_type ?? "") === "Room" ? "checked" : "" ?>
                                    required>

                                <label class="form-check-label"
                                    for="location_type1">
                                    Room
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                    type="radio"
                                    id="location_type2"
                                    name="location_type"
                                    value="Common Area" <?= ($location_type ?? "") === "Common Area" ? "checked" : "" ?>>

                                <label class="form-check-label"
                                    for="location_type2">
                                    Common Area
                                </label>
                            </div>

                        </div>

                    </fieldset>

                    <div>
                        <label for="location_details" class="form-label">
                            Location Details *
                        </label>

                        <input type="text"
                            class="form-control"
                            id="location_details"
                            name="location_details"
                            value="<?= e($location_details ?? "") ?>"
                            placeholder="E.g.: K4/B/1/1A"
                            maxlength="255"
                            required>
                    </div>

                </section>

                <!-- Issue Details -->
                <section class="complaint-form-card">

                    <h2>
                        <i class="bi bi-file-earmark-text"></i>
                        Issue Details
                    </h2>

                    <div class="mb-4">

                        <label for="complaint_description"
                            class="form-label">
                            Description *
                        </label>

                        <textarea class="form-control"
                                id="complaint_description"
                                name="complaint_description"
                                placeholder="Describe the maintenance issue in detail..."
                                rows="5"
                                required><?= e($complaint_description ?? "") ?></textarea>

                    </div>

                    <fieldset>

                        <legend class="form-label">Priority *</legend>

                        <div class="complaint-priority-options">

                            <?php foreach ($priorities as $priority): ?>
                                <?php $level = strtolower($priority['Priority_level']); ?>
                                <label class="complaint-priority-option priority-<?= e($level) ?>">
                                    <input class="form-check-input" type="radio" name="priority_id"
                                        id="priority_<?= (int)$priority['Priority_ID'] ?>"
                                        value="<?= (int)$priority['Priority_ID'] ?>"
                                        <?= ($priority_id ?? "") === (string)$priority['Priority_ID'] ? "checked" : "" ?> required>
                                    <?= e($priority['Priority_level']) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>

                    </fieldset>

                </section>

                <!-- Supporting Evidence -->
                <section class="complaint-form-card">

                    <h2>
                        <i class="bi bi-image"></i>
                        Supporting Evidence
                    </h2>

                    <label for="images" class="form-label">
                        Upload images (optional)
                    </label>

                    <input type="file"
                        class="form-control"
                        id="images"
                        name="images[]"
                        accept="image/jpeg, image/png"
                        multiple>

                    <div class="form-text">
                        Accepted formats: JPEG and PNG.
                        Maximum 5 MB per image.
                    </div>

                </section>

                <!-- Form Actions -->
                <div class="complaint-form-actions">

                    <a href="dashboard.php"
                    class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-2"></i>
                        Submit Complaint
                    </button>

                </div>

            </form>
        </main>
    </div>

<script>
(() => {
    const form = document.getElementById('createComplaintForm');
    const messages = {
        complaint_title: 'Enter a complaint title.', complaint_category: 'Select a category.',
        kolej: 'Select a residential college.', location_type: 'Select a location type.',
        location_details: 'Enter location details.', complaint_description: 'Enter a description.',
        priority_id: 'Select a priority.'
    };
    function feedback(field) {
        if (!messages[field.name]) return;
        const group = Array.from(form.elements).filter(el => el.name === field.name);
        const invalid = group.some(el => !el.validity.valid);
        const id = 'create-feedback-' + field.name;
        let message = document.getElementById(id);
        if (!message && invalid) {
            message = document.createElement('div');
            message.id = id;
            message.className = 'text-danger small mt-2';
            message.setAttribute('role', 'alert');
            const anchor = field.type === 'radio' ? field.closest('fieldset') : field;
            anchor.insertAdjacentElement('afterend', message);
        }
        if (message) {
            message.hidden = !invalid;
            message.textContent = invalid ? (field.validity.valueMissing ? messages[field.name] : field.validationMessage) : '';
        }
        group.forEach(el => {
            el.setAttribute('aria-invalid', String(invalid));
            if (message) el.setAttribute('aria-describedby', id);
        });
    }
    form.addEventListener('invalid', event => feedback(event.target), true);
    ['input', 'change'].forEach(type => form.addEventListener(type, event => {
        if (document.getElementById('create-feedback-' + event.target.name)) feedback(event.target);
    }));
})();
</script>

<!--integrate footer-->
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
