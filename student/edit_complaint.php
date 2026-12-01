<?php
    $errors = [];
    $can_edit = false;

    //authentication and database connection

    //retrieve complaint id and details
    $complaint_id = $_GET['id'] ?? '';

    //validate complaint id
    if ($complaint_id === '') {
        $errors[] = "Complaint ID is required.";
    } elseif (filter_var($complaint_id, FILTER_VALIDATE_INT) === false || (int)$complaint_id <= 0) {
        $errors[] = "Invalid complaint ID.";
    } else {
        $complaint_id = (int)$complaint_id;
        $can_edit = true; //set to true for testing purposes, replace with actual ownership and status check
    }

    //retreive complaint details from database
    //verify complaint ownership (ensure the logged-in student has access to edit the complaint)
    //check if complaint status is pending to allow edit option
    //retrieve existing supporting images

    //retreive form inputs
    if ($_SERVER["REQUEST_METHOD"] === "POST" && $can_edit && empty($errors)) {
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
            $errors[] = "Location details is required.";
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
        if ($complaint_category !== "" && !in_array($complaint_category, ["1", "2", "3"], true)) {
            $errors[] = "Invalid complaint category.";
        }

        if ($kolej !== "" && !in_array($kolej, ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10"], true)) {
            $errors[] = "Invalid kolej.";
        }

        if ($priority_id !== "" && !in_array($priority_id, ["1", "2", "3"], true)) {
            $errors[] = "Invalid priority id.";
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
            //update existing complaint details in database
            //save additional uploaded images
            //insert complaint update history
            //redirect to complaint details page with success message
        }
    }

    //integrate styling and layout
    $pageTitle = "Edit Complaint";
    $layoutRole = "student";

    require_once __DIR__ . "/../includes/header.php";
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . "/../includes/student_sidebar.php"; ?>
    
    <main class="dashboard-content">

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

        <!-- Development notice -->
        <div class="alert alert-warning mb-4">
            <strong>Development preview</strong><br>
            Changes are not saved to the database yet.
        </div>

        <!-- Display validation errors -->
        <?php if (!empty($errors)): ?>

            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

        <?php if ($can_edit && $complaint_id === 1): ?>

            <!-- Complaint overview -->
            <section class="complaint-detail-card">

                <div class="edit-complaint-overview">

                    <div>
                        <p class="complaint-reference">
                            Complaint #1
                        </p>

                        <h2 class="mb-0">
                            Ceiling fan not working
                        </h2>
                    </div>

                    <span class="complaint-label label-pending">
                        <i class="bi bi-clock me-1"></i>
                        Pending
                    </span>

                </div>

            </section>

            <form method="POST" enctype="multipart/form-data">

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
                            value="<?= htmlspecialchars($complaint_title ?? 'Ceiling fan not working', ENT_QUOTES, 'UTF-8') ?>"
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

                            <?php
                            $categories = [
                                1 => 'Electrical',
                                2 => 'Plumbing',
                                3 => 'Furniture'
                            ];
                            ?>

                            <?php foreach ($categories as $id => $name): ?>

                                <option value="<?= $id ?>"
                                    <?= (string)($complaint_category ?? '1') === (string)$id ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($name) ?>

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

                            <?php
                            $kolejs = [
                                1 => 'Kolej Allamanda',
                                2 => 'Kolej Bunga Raya',
                                3 => 'Kolej Cempaka',
                                4 => 'Kolej Dahlia',
                                5 => 'Kolej Kasturi',
                                6 => 'Kolej Kenanga',
                                7 => 'Kolej Rafflesia',
                                8 => 'Kolej Sakura',
                                9 => 'Kolej Seroja',
                                10 => 'Kolej Tun Ahmad Zaidi (TAZ)'
                            ];
                            ?>

                            <?php foreach ($kolejs as $id => $name): ?>

                                <option value="<?= $id ?>"
                                    <?= (string)($kolej ?? '1') === (string)$id ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($name) ?>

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
                                        <?= ($location_type ?? 'Room') === 'Room' ? 'checked' : '' ?>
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
                                        <?= ($location_type ?? 'Room') === 'Common Area' ? 'checked' : '' ?>>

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
                            value="<?= htmlspecialchars($location_details ?? 'K4/B/1/1A', ENT_QUOTES, 'UTF-8') ?>"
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
                                required><?= htmlspecialchars($complaint_description ?? 'The ceiling fan in my room is not working even after turning on and off the switch. But the lights are working.', ENT_QUOTES, 'UTF-8') ?></textarea>

                    </div>

                    <!-- Priority -->
                    <fieldset>

                        <legend class="form-label">
                            Priority
                            <span class="text-danger">*</span>
                        </legend>

                        <div class="row g-3">

                            <div class="col-sm-4">

                                <label class="edit-radio-option priority-low-option">

                                    <input type="radio"
                                        class="form-check-input"
                                        id="priority1"
                                        name="priority_id"
                                        value="1"
                                        <?= ($priority_id ?? '3') === '1' ? 'checked' : '' ?>
                                        required>

                                    Low

                                </label>

                            </div>

                            <div class="col-sm-4">

                                <label class="edit-radio-option priority-medium-option">

                                    <input type="radio"
                                        class="form-check-input"
                                        id="priority2"
                                        name="priority_id"
                                        value="2"
                                        <?= ($priority_id ?? '3') === '2' ? 'checked' : '' ?>>

                                    Medium

                                </label>

                            </div>

                            <div class="col-sm-4">

                                <label class="edit-radio-option priority-high-option">

                                    <input type="radio"
                                        class="form-check-input"
                                        id="priority3"
                                        name="priority_id"
                                        value="3"
                                        <?= ($priority_id ?? '3') === '3' ? 'checked' : '' ?>>

                                    High

                                </label>

                            </div>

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

                    <div class="complaint-evidence-gallery mb-4">

                        <a href="sample_fanrosak.jpeg"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="complaint-evidence-item">

                            <img src="sample_fanrosak.jpeg"
                                alt="Ceiling fan not working">

                            <span>
                                <i class="bi bi-arrows-fullscreen me-1"></i>
                                View image
                            </span>

                        </a>

                    </div>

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

                    <a href="complaint_details.php?id=1"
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

        <?php elseif ($can_edit): ?>

            <div class="alert alert-warning">
                Only sample complaint #1 is available in this preview.
            </div>

        <?php elseif (empty($errors)): ?>

            <div class="alert alert-warning">
                You do not have permission to edit this complaint.
            </div>

        <?php endif; ?>

    </main>
</div>

<!--footer-->
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
