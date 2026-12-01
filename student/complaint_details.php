<?php
    $errors = [];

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
    }

    //retrieve complaint details from database
    //verify complaint ownership (ensure the logged-in student has access to view the complaint)
    //display feedback when complaint is not found 
    //retrieve supporting images
    //retrieve update history
    //check if complaint status is pending to allow edit or withdraw options

    //integrate styling and layout
    $pageTitle = "Complaint Details";
    $layoutRole = "student";

    require_once __DIR__ . "/../includes/header.php";
?>

<div class="dashboard-layout">
    <?php require_once __DIR__ . "/../includes/student_sidebar.php"; ?>

    <main class="dashboard-content">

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

        <?php elseif ($complaint_id !== 1): ?>

            <div class="alert alert-warning">
                Only sample complaint #1 is available in this preview.
            </div>

        <?php else: ?>

            <!-- Complaint overview -->
            <section class="complaint-detail-card">

                <div class="complaint-detail-heading">

                    <div>
                        <p class="complaint-reference">
                            Complaint #1
                        </p>

                        <h2>Ceiling fan not working</h2>
                    </div>

                    <div class="complaint-detail-badges">

                        <span class="complaint-label label-pending">
                            <i class="bi bi-clock me-1"></i>
                            Pending
                        </span>

                        <span class="complaint-label label-high">
                            High Priority
                        </span>

                    </div>

                </div>

                <div class="complaint-detail-grid">

                    <div class="complaint-detail-item">
                        <span>Complaint ID</span>
                        <p>#1</p>
                    </div>

                    <div class="complaint-detail-item">
                        <span>Category</span>
                        <p>Electrical</p>
                    </div>

                    <div class="complaint-detail-item">
                        <span>Date Submitted</span>
                        <p>28/11/2026</p>
                    </div>

                    <div class="complaint-detail-item">
                        <span>Last Updated</span>
                        <p>28/11/2026</p>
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
                        <p>Kolej Allamanda</p>
                    </div>

                    <div class="complaint-detail-item">
                        <span>Location Type</span>
                        <p>Room</p>
                    </div>

                    <div class="complaint-detail-item">
                        <span>Location Details</span>
                        <p>K4/B/1/1A</p>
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
                    The ceiling fan in my room is not working
                    even after turning on and off the switch.
                    But the lights are working.
                </p>

            </section>

            <!-- Supporting evidence -->
            <section class="complaint-detail-card">

                <h2 class="complaint-section-heading">
                    <i class="bi bi-image"></i>
                    Supporting Evidence
                </h2>

                <div class="complaint-evidence-gallery">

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
                            <tr>

                                <td>28/11/2026</td>

                                <td>
                                    <span class="complaint-label label-pending">
                                        Pending
                                    </span>
                                </td>

                                <td>
                                    <span class="complaint-label label-high">
                                        High
                                    </span>
                                </td>

                                <td>Complaint Submitted</td>

                            </tr>
                        </tbody>

                    </table>

                </div>

            </section>

                <!-- Complaint actions -->
                <div class="complaint-detail-actions">

                    <button type="button"
                            class="btn btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#confirmationModal"
                            data-confirm-title="Withdraw complaint?"
                            data-confirm-message="Are you sure you want to withdraw this complaint? Your complaint history will be retained."
                            data-confirm-button="Withdraw Complaint">

                        <i class="bi bi-x-circle me-2"></i>
                        Withdraw Complaint

                    </button>

                    <a href="edit_complaint.php?id=1"
                    class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i>
                        Edit Complaint
                    </a>

                </div>

        <?php endif; ?>


    </main>
</div>

<!--footer-->
<?php require_once __DIR__ . "/../includes/confirmation_modal.php"; ?>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>