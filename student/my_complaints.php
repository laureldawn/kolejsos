<?php
    $errors = [];
    
    //authentication and database connection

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

    require_once __DIR__ . "/../includes/header.php";
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . "/../includes/student_sidebar.php"; ?>

    <main class="dashboard-content">

        <!-- Page heading -->
        <div class="complaints-page-heading mb-4">

            <div>
                <h1 class="dashboard-title">My Complaints</h1>

                <p class="text-muted mb-0">
                    View and track your submitted complaints.
                </p>
            </div>

            <a href="create_complaint.php"
            class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>
                Submit New Complaint
            </a>

        </div>

        <!-- Development notice -->
        <div class="alert alert-warning mb-4">
            <strong>Development preview</strong><br>
            This page currently displays sample data.
        </div>

        <!-- Display validation errors -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Search and filters -->
        <div class="complaints-filter-card mb-4">

            <h2>
                <i class="bi bi-sliders me-2"></i>
                Search &amp; Filter
            </h2>

            <form method="GET">

                <div class="mb-4">

                    <label for="search" class="form-label">
                        Search Complaints
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input
                            id="search"
                            name="search"
                            type="search"
                            class="form-control"
                            placeholder="Search by complaint title..."
                            maxlength="100"
                            value="<?= htmlspecialchars($search) ?>"
                        >

                    </div>

                </div>

                <div class="row g-3">

                    <!-- Status filter -->
                    <div class="col-md-4">

                        <label for="complaint_status"
                            class="form-label">
                            Status
                        </label>

                        <select id="complaint_status"
                                name="complaint_status"
                                class="form-select">

                            <option value="">All statuses</option>

                            <option value="1"
                                <?= $complaint_status === "1" ? "selected" : "" ?>>
                                Pending
                            </option>

                            <option value="2"
                                <?= $complaint_status === "2" ? "selected" : "" ?>>
                                In Progress
                            </option>

                            <option value="3"
                                <?= $complaint_status === "3" ? "selected" : "" ?>>
                                Resolved
                            </option>

                            <option value="4"
                                <?= $complaint_status === "4" ? "selected" : "" ?>>
                                Withdrawn
                            </option>

                        </select>

                    </div>

                    <!-- Category filter -->
                    <div class="col-md-4">

                        <label for="complaint_category"
                            class="form-label">
                            Category
                        </label>

                        <select id="complaint_category"
                                name="complaint_category"
                                class="form-select">

                            <option value="">All categories</option>

                            <option value="1"
                                <?= $complaint_category === "1" ? "selected" : "" ?>>
                                Electrical
                            </option>

                            <option value="2"
                                <?= $complaint_category === "2" ? "selected" : "" ?>>
                                Plumbing
                            </option>

                            <option value="3"
                                <?= $complaint_category === "3" ? "selected" : "" ?>>
                                Furniture
                            </option>

                        </select>

                    </div>

                    <!-- Priority filter -->
                    <div class="col-md-4">

                        <label for="priority_id"
                            class="form-label">
                            Priority
                        </label>

                        <select id="priority_id"
                                name="priority_id"
                                class="form-select">

                            <option value="">All priorities</option>

                            <option value="1"
                                <?= $priority_id === "1" ? "selected" : "" ?>>
                                Low
                            </option>

                            <option value="2"
                                <?= $priority_id === "2" ? "selected" : "" ?>>
                                Medium
                            </option>

                            <option value="3"
                                <?= $priority_id === "3" ? "selected" : "" ?>>
                                High
                            </option>

                        </select>

                    </div>

                </div>

                <!-- Filter buttons -->
                <div class="complaints-filter-actions mt-4">

                    <a href="my_complaints.php"
                    class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>
                        Reset
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="bi bi-funnel me-2"></i>
                        Apply Filters
                    </button>

                </div>

            </form>

        </div>

        <!-- Complaint records -->
        <div class="complaints-record-card">

            <h2>
                <i class="bi bi-clipboard-check me-2"></i>
                Complaint Records
            </h2>

            <div class="table-responsive">

                <table class="table complaints-record-table align-middle">

                    <thead>
                        <tr>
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

                        <!-- Temporary sample complaint -->
                        <tr>

                            <td>#1</td>

                            <td>Ceiling fan not working</td>

                            <td>Electrical</td>

                            <td>
                                <span class="complaint-label label-high">
                                    High
                                </span>
                            </td>

                            <td>
                                <span class="complaint-label label-pending">
                                    Pending
                                </span>
                            </td>

                            <td>28/11/2026</td>

                            <td>

                                <div class="complaints-table-actions">

                                    <a href="complaint_details.php?id=1"
                                    class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>
                                        View
                                    </a>

                                    <a href="edit_complaint.php?id=1"
                                    class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil me-1"></i>
                                        Edit
                                    </a>

                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            disabled>
                                        <i class="bi bi-x-circle me-1"></i>
                                        Withdraw
                                    </button>

                                </div>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </main> 
</div>

<!--footer-->
<?php require_once __DIR__ . "/../includes/footer.php"; ?>