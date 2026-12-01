<?php
    //authentication 
    require_once __DIR__ . "/../includes/auth.php";
    require_role("Student");

    $student = current_user();
    $student_id = $student['id'];

    $errors = [];

    //database connection through auth.php


    $validation_successful = false;

    //reusable input retrieval function
    function getPostValue($name) {
        $value = $_POST[$name] ?? "";

        return is_string($value) ? trim($value):"";
    }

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

            //connect to database from Kadro's part through auth.php
            //insert complaint with pending status need database
            //save uploaded images need database
            //insert initial update history need database

            //redirect student 
            redirect("/student/my_complaints.php");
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

        <main class="dashboard-content">

            <h1 class="dashboard-title">Submit Complaint</h1>

            <!--display validation errors and success message-->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <div><?= e($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($validation_successful): ?>
                <div class="alert alert-success">
                    Complaint submitted successfully!
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <h2>Complaint Information</h2>
                <label for="complaint_title">Complaint Title</label>
                <input type="text" id="complaint_title" name="complaint_title" placeholder="E.g.: Ceiling fan not working" maxlength="100" required>
                
                <br><br>
                
                <label for="complaint_category">Category</label>
                <select id="complaint_category" name="complaint_category" required>
                    <option value="">Select complaint category</option>
                    <option value="1">Electrical</option>
                    <option value="2">Plumbing</option>
                    <option value="3">Furniture</option>
                </select>

                <hr>

                <h2>Location Information</h2>
                <label for="kolej">Residential College (Kolej)</label>
                <select id="kolej" name="kolej" required>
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

                <br><br>

                <label>Location Type</label><br>
                <input type="radio" id="location_type1" name="location_type" value="Room" required>
                <label for="location_type1">Room</label>

                <input type="radio" id="location_type2" name="location_type" value="Common Area">
                <label for="location_type2">Common Area</label>

                <br><br>

                <label for="location_details">Location Details</label>
                <input type="text" id="location_details" name="location_details" placeholder="E.g.: K4/B/1/1A" maxlength="255" required>

                <hr>

                <h2>Issue Details</h2>
                <label for="complaint_description">Description</label>
                <textarea id="complaint_description" name="complaint_description" placeholder="Describe the maintenance issue in detail..." rows="5" cols="40" required></textarea>

                <br><br>

                <label>Priority</label><br>
                <input type="radio" id="priority1" name="priority_id" value="1" required>
                <label for="priority1">Low</label>

                <input type="radio" id="priority2" name="priority_id" value="2">
                <label for="priority2">Medium</label>

                <input type="radio" id="priority3" name="priority_id" value="3">
                <label for="priority3">High</label>

                <hr>

                <h2>Supporting Evidence</h2>
                <label for="images">Upload images (optional)</label>
                <input type="file" id="images" name="images[]" accept="image/jpeg, image/png" multiple>

                <hr>

                <a href="dashboard.php">Cancel</a>
                <input type="submit" value="Submit Complaint">

            </form>
        </main>
    </div>

<!--integrate footer-->
<?php require_once __DIR__ . "/../includes/footer.php"; ?>