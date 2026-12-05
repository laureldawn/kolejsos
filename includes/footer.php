<?php
// Shared footer: receives base URL and presentation role.
// Renders navigation and loads JavaScript; no database operations.
$baseUrl = rtrim($baseUrl ?? (defined('BASE_URL') ? BASE_URL : '/kolejsos'), '/');
$layoutRole = $layoutRole ?? 'guest';
?>
<footer class="main-footer kolej-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <h2 class="footer-brand"><img
                    src="<?= htmlspecialchars($baseUrl) ?>/assets/images/logo.png"
                    alt=""
                    class="footer-logo"
                >KolejSOS</h2>
                <p>Better college living. Made simple.</p>
                <p class="footer-description">Residential College Maintenance Reporting and Tracking System.</p>
            </div>
            <?php if ($layoutRole === 'guest'): ?>
                <div class="col-6 col-lg-3">
                    <h3>Explore</h3>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php">Home</a>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php#how-it-works">How it works</a>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php#categories">Categories</a>
                </div>
                <div class="col-6 col-lg-3">
                    <h3>Account</h3>
                    <?php if (($homepageRole ?? null) === 'Student'): ?>
                        <a href="<?= e($baseUrl) ?>/student/dashboard.php">Dashboard</a>
                        <a href="<?= e($baseUrl) ?>/student/create_complaint.php">Submit complaint</a>
                        <a href="<?= e($baseUrl) ?>/student/my_complaints.php">My complaints</a>
                    <?php elseif (($homepageRole ?? null) === 'Admin'): ?>
                        <a href="<?= e($baseUrl) ?>/admin/dashboard.php">Admin Dashboard</a>
                        <a href="<?= e($baseUrl) ?>/admin/complaints.php">Manage complaints</a>
                        <a href="<?= e($baseUrl) ?>/admin/categories.php">Manage categories</a>
                    <?php else: ?>
                        <a href="<?= htmlspecialchars($baseUrl) ?>/login.php">Log in</a>
                        <a href="<?= htmlspecialchars($baseUrl) ?>/register.php">Register</a>
                    <?php endif; ?>
                </div>
            <?php elseif ($layoutRole === 'student'): ?>
                <div class="col-lg-6">
                    <h3>Student portal</h3>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php">Home</a>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/student/dashboard.php">Dashboard</a>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/student/create_complaint.php">Submit complaint</a>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/student/my_complaints.php">My complaints</a>
                </div>
            <?php elseif ($layoutRole === 'admin'): ?>
                <div class="col-lg-6">
                    <h3>Admin portal</h3>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php">Home</a>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/admin/dashboard.php">Dashboard</a>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/admin/complaints.php">Manage complaints</a>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/admin/categories.php">Manage categories</a>
                </div>
            <?php endif; ?>
        </div>
        <hr>
        <div class="footer-bottom">
            <p>Universiti Malaysia Sarawak (UNIMAS)</p>
            <p>KMK3393 Web Programming | Semester 1, 2026/2027</p>
        </div>
    </div>
</footer>
<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Shared JavaScript -->
<script src="<?= htmlspecialchars($baseUrl) ?>/assets/js/app.js"></script>
</body>
</html>
