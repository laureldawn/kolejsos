<?php
    $errors=[];
    $validation_successful = false;

    //reusable input retrieval function
    function getPostValue($name) {
        $value = $_POST[$name] ?? "";

        return is_string($value) ? trim($value):"";
    }

    //retrieve form inputs
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

        //check validation results
        if (empty($errors)) {
            $validation_successful = true;

            //connect to database from Kadro's part
            //retrieve logged-in student ID from Ashley
            //insert complaint with pending status need database
            //save uploaded images need database
            //insert initial update history need database

            //redirect student 
            header("Location: my_complaints.php");
            exit;
        }
    }

    //integrate styling and layout
    $pageTitle = "Submit Complaint";
    $layoutRole = "student";

    require_once __DIR__ . "/../includes/header.php";
?>

    <div class="dashboard-layout">
        <?php require_once __DIR__ . "/../includes/student_sidebar.php"; ?>

        <main class="dashboard-content">

            <h1 class="dashboard-title">Submit Complaint</h1>
            <p class="text-muted mb-4">
                Provide details about the maintenance issue
                in your residential college.
            </p>

            <div class="alert alert-warning mb-4">
                <strong>Development preview</strong><br>
                Form validation is available. Complaints are
                not yet saved to the database.
            </div>

            <!--display validation errors and success message-->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <div><?= htmlspecialchars($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($validation_successful): ?>
                <div class="alert alert-success">
                    Complaint submitted successfully!
                </div>
            <?php endif; ?>

            <form method="POST"
                enctype="multipart/form-data"
                class="complaint-form">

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
                            <option value="1">Electrical</option>
                            <option value="2">Plumbing</option>
                            <option value="3">Furniture</option>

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
                            <option value="1">Kolej Allamanda</option>
                            <option value="2">Kolej Bunga Raya</option>
                            <option value="3">Kolej Cempaka</option>
                            <option value="4">Kolej Dahlia</option>
                            <option value="5">Kolej Kasturi</option>
                            <option value="6">Kolej Kenanga</option>
                            <option value="7">Kolej Rafflesia</option>
                            <option value="8">Kolej Sakura</option>
                            <option value="9">Kolej Seroja</option>
                            <option value="10">Kolej Tun Ahmad Zaidi (TAZ)</option>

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
                                    value="Room"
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
                                    value="Common Area">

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
                                required></textarea>

                    </div>

                    <fieldset>

                        <legend class="form-label">Priority *</legend>

                        <div class="complaint-priority-options">

                            <label class="complaint-priority-option priority-low">

                                <input class="form-check-input"
                                    type="radio"
                                    id="priority1"
                                    name="priority_id"
                                    value="1"
                                    required>

                                Low

                            </label>

                            <label class="complaint-priority-option priority-medium">

                                <input class="form-check-input"
                                    type="radio"
                                    id="priority2"
                                    name="priority_id"
                                    value="2">

                                Medium

                            </label>

                            <label class="complaint-priority-option priority-high">

                                <input class="form-check-input"
                                    type="radio"
                                    id="priority3"
                                    name="priority_id"
                                    value="3">

                                High

                            </label>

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

<!--integrate footer-->
<?php require_once __DIR__ . "/../includes/footer.php"; ?>