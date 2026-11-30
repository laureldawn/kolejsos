<?php
// Development-only interface preview. No submission or database operations.
$pageTitle = 'Form Preview';
$baseUrl = '/kolejsos';
$layoutRole = 'student';
require __DIR__ . '/includes/header.php';
?>
<div class="dashboard-layout">
    <?php require __DIR__ . '/includes/student_sidebar.php'; ?>
    <main class="dashboard-content">
        <div class="alert alert-warning">Development preview — no data is submitted or saved.</div>
        <h1 class="dashboard-title">Submit a complaint</h1>
        <p class="dashboard-subtitle">Tell us about your maintenance issue.</p>
        <section class="form-card" style="max-width: 900px;">
            <h2 class="form-card-title">Complaint details</h2>
            <p class="form-text mb-4">Fields marked * are required in the intended form.</p>
            <div class="mb-3">
                <label class="form-label" for="title">Complaint title <span class="required-mark">*</span></label>
                <input class="form-control" id="title" placeholder="Enter complaint title" required>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label" for="category">Category <span class="required-mark">*</span></label>
                    <select class="form-select" id="category" required><option value="">Select category</option><option>Electrical</option><option>Plumbing</option><option>Furniture</option><option>Facilities</option></select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="location">Location type <span class="required-mark">*</span></label>
                    <select class="form-select" id="location" required><option value="">Select location</option><option>Room</option><option>Common Area</option></select>
                </div>
            </div>
            <div class="mb-3"><label class="form-label" for="details">Location details <span class="required-mark">*</span></label><input class="form-control" id="details" placeholder="Room number or common area" required></div>
            <div class="mb-3"><label class="form-label" for="description">Description <span class="required-mark">*</span></label><textarea class="form-control" id="description" placeholder="Describe the maintenance issue" required></textarea></div>
            <div class="upload-area mb-3"><i class="bi bi-cloud-upload" aria-hidden="true"></i><label class="form-label d-block" for="images">Supporting images (optional)</label><input class="form-control" type="file" id="images" accept="image/*" multiple><div class="form-text">Files are selected locally only; nothing is uploaded.</div></div>
            <div class="form-actions"><button type="button" class="btn btn-primary" disabled>Submit complaint</button><a class="btn btn-secondary" href="<?= htmlspecialchars($baseUrl) ?>/student_dashboard_preview.php">Cancel</a></div>
        </section>
        <section class="form-card mt-4" style="max-width: 900px;">
            <h2 class="form-card-title">Feedback examples</h2>
            <div class="alert alert-success">Example: Complaint submitted successfully.</div>
            <div class="alert alert-danger">Example: Please correct the highlighted fields.</div>
            <label class="form-label" for="invalidExample">Invalid input example</label><input id="invalidExample" class="form-control is-invalid" aria-invalid="true" aria-describedby="invalidMessage"><div id="invalidMessage" class="invalid-feedback">Please enter a complaint title.</div>
        </section>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
