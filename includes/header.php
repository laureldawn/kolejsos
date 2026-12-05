<?php
// Shared page header.
// Receives the page title, base URL and layout role.
// Does not perform authentication or database operations.

$pageTitle = $pageTitle ?? 'KolejSOS';
$baseUrl = $baseUrl ?? (defined('BASE_URL') ? BASE_URL : '/kolejsos');
$layoutRole = $layoutRole ?? 'guest';

$baseUrl = rtrim($baseUrl, '/');
$showLogout = in_array($layoutRole, ['student', 'admin'], true)
    && function_exists('is_logged_in') && is_logged_in();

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

<nav class="navbar navbar-expand-lg navbar-light main-navbar sticky-top<?= in_array($layoutRole, ['student', 'admin'], true) ? ' portal-navbar' : '' ?>">

    <div class="<?= in_array($layoutRole, ['student', 'admin'], true) ? 'container-fluid' : 'container' ?>">

        <div class="d-flex align-items-center gap-2 brand-group">
        <?php if (in_array($layoutRole, ['student', 'admin'], true)): ?>
            <button type="button" id="sidebarToggle" class="portal-sidebar-toggle"
                aria-label="Toggle sidebar" aria-controls="portalSidebar" aria-expanded="true" hidden>
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
        <?php endif; ?>
            <a class="navbar-brand"
                href="<?= htmlspecialchars($baseUrl) ?>/index.php">

            <img
                src="<?= htmlspecialchars($baseUrl) ?>/assets/images/logo.png"
                alt=""
                class="brand-logo"
            >
            KolejSOS
        </a>
        </div>

        <?php if ($layoutRole === 'guest'): ?>
        <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>
        <?php endif; ?>

        <div class="<?= $layoutRole === 'guest' ? 'collapse navbar-collapse' : 'ms-auto' ?>" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3<?= $layoutRole !== 'guest' ? ' flex-row align-items-center gap-2' : '' ?>">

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
                            How it works
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                            href="<?= htmlspecialchars($baseUrl) ?>/index.php#categories">
                            Categories
                        </a>
                    </li>

                    <?php if (in_array($homepageRole ?? null, ['Student', 'Admin'], true) && function_exists('is_logged_in') && is_logged_in()): ?>
                        <li class="nav-item">
                            <a class="btn btn-primary nav-register px-4" href="<?= e($baseUrl . dashboard_for($homepageRole)) ?>">
                                <?= $homepageRole === 'Admin' ? 'Admin Dashboard' : 'Dashboard' ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <form method="post" action="<?= e($baseUrl . '/logout.php') ?>" class="m-0">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline-primary">Log out</button>
                            </form>
                        </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link"
                            href="<?= htmlspecialchars($baseUrl) ?>/login.php">
                            Log in
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-primary nav-register px-4"
                            href="<?= htmlspecialchars($baseUrl) ?>/register.php">
                            Get started <i class="bi bi-arrow-up-right ms-1" aria-hidden="true"></i>
                        </a>
                    </li>

                    <?php endif; ?>

                <?php else: ?>

                    <li class="nav-item">
                        <span class="navbar-text portal-label d-none d-md-inline">

                            <i class="bi bi-person-circle me-2"></i>

                            <?= htmlspecialchars(ucfirst($layoutRole)) ?>
                            Portal

                        </span>
                    </li>

                    <?php if ($showLogout): ?>
                        <li class="nav-item">
                            <form method="post" action="<?= e($baseUrl . '/logout.php') ?>" class="m-0">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline-primary btn-sm" aria-label="Log out">
                                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                    <span class="d-none d-sm-inline ms-1">Logout</span>
                                </button>
                            </form>
                        </li>
                    <?php endif; ?>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>
