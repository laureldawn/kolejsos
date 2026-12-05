<?php
// Public KolejSOS homepage.
// Loads shared layout components.
// Reads the existing session for role-specific navigation; no complaint writes.
require_once __DIR__ . '/includes/auth.php';
header('Cache-Control: no-store, no-cache, must-revalidate');
$homepageRole = null;
if (is_logged_in()) {
    if (isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > SESSION_IDLE_LIMIT) {
        destroy_session();
    } elseif (in_array($_SESSION['role'], ['Student', 'Admin'], true)) {
        $homepageRole = $_SESSION['role'];
        $_SESSION['last_activity'] = time();
    }
}

$pageTitle = 'Home';
$layoutRole = 'guest';
$baseUrl = rtrim(BASE_URL, '/');

require_once __DIR__ . '/includes/header.php';
?>



    <main class="home-page">
    <section class="home-hero">
        <div class="container">
            <p class="home-kicker">Built for better campus living</p>
            <h1 class="home-title">Better college living.<br><span>Made simple.</span></h1>
            <p class="home-intro">Report maintenance issues and track their progress in your UNIMAS residential college, all in one place.</p>
            <div class="home-actions">
                <?php if ($homepageRole === 'Student'): ?>
                    <a href="<?= e($baseUrl) ?>/student/create_complaint.php" class="btn btn-primary">Report an issue <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    <a href="<?= e($baseUrl) ?>/student/my_complaints.php" class="btn home-login">My Complaints</a>
                <?php elseif ($homepageRole === 'Admin'): ?>
                    <a href="<?= e($baseUrl) ?>/admin/complaints.php" class="btn btn-primary">Manage complaints <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    <a href="<?= e($baseUrl) ?>/admin/dashboard.php" class="btn home-login">Dashboard</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-primary">Get started <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    <a href="login.php" class="btn home-login">Log in</a>
                <?php endif; ?>
            </div>
            <div id="how-it-works" class="home-steps">
                <h2 class="h4 mb-3">How it works</h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <article class="home-step surface-yellow">
                            <div class="home-step-top"><span>01</span><i class="bi bi-pencil-square" aria-hidden="true"></i></div>
                            <h3>Report.</h3>
                            <p>Submit an issue with its location, details and optional images.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="home-step surface-teal">
                            <div class="home-step-top"><span>02</span><i class="bi bi-clock" aria-hidden="true"></i></div>
                            <h3>Track.</h3>
                            <p>View your complaints and follow their current status.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="home-step surface-coral">
                            <div class="home-step-top"><span>03</span><i class="bi bi-check-circle" aria-hidden="true"></i></div>
                            <h3>Resolve.</h3>
                            <p>Check complaint updates and see whether the issue has been resolved.</p>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Residential college campus photograph -->
    <section class="campus-photo-section">
        <div class="container">
            <img
                src="<?= htmlspecialchars($baseUrl) ?>/assets/images/college-campus.png"
                alt="Residential college buildings surrounded by greenery"
                class="campus-photo"
            >
        </div>
    </section>
    <section class="home-section home-about">
        <div class="container">
            <p class="home-kicker">Your college. Your community.</p>
            <h2>A better space starts with you.</h2>
            <p>KolejSOS makes residential college maintenance reporting simpler and more accessible for the UNIMAS community.</p>
        </div>
    </section>
    <section id="categories" class="home-section home-categories">
        <div class="container">
            <p class="home-kicker">Maintenance categories</p>
            <h2>What can you report?</h2>
            <p>Examples of common residential college maintenance issues.</p>
            <div class="row g-3 mt-3">
                <div class="col-sm-6 col-lg-3">
                <article class="category-content">
                    <i class="bi bi-lightning-charge category-icon"
                    aria-hidden="true"></i>

                    <div class="category-text">
                        <h3>Electrical</h3>
                        <p>Faulty lights, fans and power sockets.</p>
                    </div>
                </article>
                </div>
                <div class="col-sm-6 col-lg-3">
                <article class="category-content">
                    <i class="bi bi-droplet category-icon"
                    aria-hidden="true"></i>

                    <div class="category-text">
                        <h3>Plumbing</h3>
                        <p>Water leaks, blocked drains and broken taps.</p>
                    </div>
                </article>
                </div>
                <div class="col-sm-6 col-lg-3">
                <article class="category-content">
                    <i class="bi bi-door-open category-icon"
                    aria-hidden="true"></i>

                    <div class="category-text">
                        <h3>Furniture</h3>
                        <p>Damaged beds, desks, chairs and cupboards.</p>
                    </div>
                </article>
                </div>
                <div class="col-sm-6 col-lg-3">
                <article class="category-content">
                    <i class="bi bi-building category-icon"
                    aria-hidden="true"></i>

                    <div class="category-text">
                        <h3>Facilities</h3>
                        <p>Issues involving rooms and common areas.</p>
                    </div>
                </article>
                </div>
            </div>
        </div>
    </section>
    <section class="home-cta">
        <div class="container">
            <h2>Make your college a better place.</h2>
            <?php if ($homepageRole === 'Student'): ?>
                <p>Report maintenance issues and follow your complaint updates.</p>
                <a href="<?= e($baseUrl) ?>/student/create_complaint.php" class="btn btn-primary">Submit complaint</a>
            <?php elseif ($homepageRole === 'Admin'): ?>
                <p>Review maintenance reports and keep complaint progress up to date.</p>
                <a href="<?= e($baseUrl) ?>/admin/complaints.php" class="btn btn-primary">Manage complaints</a>
            <?php else: ?>
                <p>Create an account to get started with KolejSOS.</p>
                <a href="register.php" class="btn btn-primary">Register now <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

