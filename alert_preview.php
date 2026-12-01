<?php
$pageTitle = 'System Alerts Preview';
$baseUrl = '/kolejsos';
$layoutRole = 'guest';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/alert.php';
?>

<main class="container py-5">

    <h1>System Alerts Preview</h1>

    <p class="mb-4">
        Testing reusable feedback messages.
    </p>

    <?php

    renderAlert(
        'success',
        'Your complaint has been submitted successfully.'
    );

    renderAlert(
        'error',
        'Please correct the highlighted fields and try again.'
    );

    renderAlert(
        'warning',
        'Only pending complaints can be edited.'
    );

    renderAlert(
        'info',
        'Your complaint is currently being reviewed.'
    );

    ?>

</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>