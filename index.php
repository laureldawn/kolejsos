

<?php
// Public KolejSOS homepage.
// Loads shared layout components.
// No form input or database operations.

$pageTitle = 'Home';
$layoutRole = 'guest';
$baseUrl = '/kolejsos';

require_once __DIR__ . '/includes/header.php';
?>



    <main>

        <!-- ================= HERO SECTION ================= -->

        <section class="hero-section">

            <div class="container">
                <div class="row align-items-center g-5">

                    <div class="col-lg-7">

                        <span class="hero-label">
                            <i class="bi bi-building me-1"></i>
                            UNIMAS Residential Colleges
                        </span>

                        <h1 class="hero-title mt-3">
                            Report. Track. Resolve.
                        </h1>

                        <p class="hero-description mt-3">
                            A simpler way to report maintenance
                            issues and track their progress in
                            your residential college.
                        </p>

                        <div class="d-flex flex-wrap gap-3 mt-4">

                            <a href="register.php"
                                class="btn btn-primary btn-lg">
                                Get Started
                                <i class="bi bi-arrow-right ms-2"></i>
                            </a>

                            <a href="login.php"
                                class="btn btn-outline-primary btn-lg">
                                Login
                            </a>

                        </div>

                    </div>

                    <!-- Hero illustration using Bootstrap Icons -->
                    <div class="col-lg-5 text-center">

                        <div class="hero-illustration"
                            aria-hidden="true">
                            <i class="bi bi-clipboard-check"></i>
                        </div>

                    </div>

                </div>
            </div>

        </section>


        <!-- ================= HOW IT WORKS ================= -->

        <section id="how-it-works" class="section-padding bg-white">

            <div class="container">

                <div class="text-center mb-5">
                    <h2 class="section-title">
                        How KolejSOS Works
                    </h2>

                    <p class="text-muted">
                        Report maintenance issues in three simple steps.
                    </p>
                </div>

                <div class="row g-4">

                    <!-- Step 1 -->
                    <div class="col-md-4">
                        <div class="card feature-card h-100 text-center">

                            <div class="card-body p-4">

                                <div class="feature-icon">
                                    <i class="bi bi-pencil-square"></i>
                                </div>

                                <h4 class="mt-4">1. Report</h4>

                                <p class="text-muted mb-0">
                                    Submit a maintenance complaint
                                    with the issue details, location
                                    and optional supporting images.
                                </p>

                            </div>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="col-md-4">
                        <div class="card feature-card h-100 text-center">

                            <div class="card-body p-4">

                                <div class="feature-icon">
                                    <i class="bi bi-search"></i>
                                </div>

                                <h4 class="mt-4">2. Track</h4>

                                <p class="text-muted mb-0">
                                    View your submitted complaints
                                    and monitor their current
                                    maintenance status.
                                </p>

                            </div>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="col-md-4">
                        <div class="card feature-card h-100 text-center">

                            <div class="card-body p-4">

                                <div class="feature-icon">
                                    <i class="bi bi-check-circle"></i>
                                </div>

                                <h4 class="mt-4">3. Resolve</h4>

                                <p class="text-muted mb-0">
                                    View complaint updates and
                                    check whether your reported
                                    issue has been resolved.
                                </p>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </section>


        <!-- ================= MAINTENANCE CATEGORIES ================= -->

        <section id="categories" class="section-padding category-section">

            <div class="container">

                <div class="text-center mb-5">

                    <h2 class="section-title">
                        What Can You Report?
                    </h2>

                    <p class="text-muted">
                        Common maintenance issues in residential colleges.
                    </p>

                </div>

                <div class="row g-4">

                    <!-- Electrical -->
                    <div class="col-sm-6 col-lg-3">
                        <div class="card category-card h-100">
                            <div class="card-body text-center p-4">

                                <i class="bi bi-lightning-charge category-icon"></i>

                                <h5 class="mt-3">Electrical</h5>

                                <p class="text-muted small mb-0">
                                    Faulty lights, fans and power sockets.
                                </p>

                            </div>
                        </div>
                    </div>

                    <!-- Plumbing -->
                    <div class="col-sm-6 col-lg-3">
                        <div class="card category-card h-100">
                            <div class="card-body text-center p-4">

                                <i class="bi bi-droplet category-icon"></i>

                                <h5 class="mt-3">Plumbing</h5>

                                <p class="text-muted small mb-0">
                                    Water leaks, blocked drains and broken taps.
                                </p>

                            </div>
                        </div>
                    </div>

                    <!-- Furniture -->
                    <div class="col-sm-6 col-lg-3">
                        <div class="card category-card h-100">
                            <div class="card-body text-center p-4">

                                <i class="bi bi-door-open category-icon"></i>

                                <h5 class="mt-3">Furniture</h5>

                                <p class="text-muted small mb-0">
                                    Damaged beds, desks, chairs and cupboards.
                                </p>

                            </div>
                        </div>
                    </div>

                    <!-- Facilities -->
                    <div class="col-sm-6 col-lg-3">
                        <div class="card category-card h-100">
                            <div class="card-body text-center p-4">

                                <i class="bi bi-building category-icon"></i>

                                <h5 class="mt-3">Facilities</h5>

                                <p class="text-muted small mb-0">
                                    Issues involving rooms and common areas.
                                </p>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </section>


        <!-- ================= CALL TO ACTION ================= -->

        <section class="cta-section text-center">

            <div class="container">

                <h2 class="fw-bold">
                    Ready to report an issue?
                </h2>

                <p class="mt-3 mb-4">
                    Create an account to get started with KolejSOS.
                </p>

                <a href="register.php"
                    class="btn btn-light btn-lg fw-semibold px-4">
                    Register Now
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>

        </section>

    </main>


  
<?php
require_once __DIR__ . '/includes/footer.php';
?>

