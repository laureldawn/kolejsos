
<?php
// Shared page header.
// Receives the page title, base URL and layout role.
// Does not perform authentication or database operations.

$pageTitle = $pageTitle ?? 'KolejSOS';
$baseUrl = $baseUrl ?? '/kolejsos';
$layoutRole = $layoutRole ?? 'guest';

$baseUrl = rtrim($baseUrl, '/');

$homePage = match ($layoutRole) {
    'student' => '/student/dashboard.php',
    'admin' => '/admin/dashboard.php',
    default => '/index.php'
};
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
        | KolejSOS
    </title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- Shared CSS -->
    <link rel="stylesheet"
        href="<?= htmlspecialchars($baseUrl) ?>/assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark main-navbar sticky-top">

    <div class="container">

        <a class="navbar-brand fw-bold"
            href="<?= htmlspecialchars($baseUrl . $homePage) ?>">

            <i class="bi bi-tools me-2"></i>
            KolejSOS
        </a>

        <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <?php if ($layoutRole === 'guest'): ?>

                    <li class="nav-item">
                        <a class="nav-link"
                            href="<?= htmlspecialchars($baseUrl) ?>/index.php">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                            href="<?= htmlspecialchars($baseUrl) ?>/index.php#how-it-works">
                            How It Works
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                            href="<?= htmlspecialchars($baseUrl) ?>/index.php#categories">
                            Categories
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                            href="<?= htmlspecialchars($baseUrl) ?>/login.php">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-light fw-semibold px-4"
                            href="<?= htmlspecialchars($baseUrl) ?>/register.php">
                            Register
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <span class="navbar-text text-white">

                            <i class="bi bi-person-circle me-2"></i>

                            <?= htmlspecialchars(ucfirst($layoutRole)) ?>
                            Portal

                        </span>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>
