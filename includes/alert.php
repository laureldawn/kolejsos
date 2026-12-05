<?php
// Reusable feedback alert.
// Receives an alert type and message.
// Displays feedback without modifying the database.

function renderAlert($type, $message)
{
    $types = [
        'success' => [
            'title' => 'Success',
            'icon' => 'check-circle'
        ],
        'error' => [
            'title' => 'Error',
            'icon' => 'x-circle'
        ],
        'warning' => [
            'title' => 'Warning',
            'icon' => 'exclamation-triangle'
        ],
        'info' => [
            'title' => 'Information',
            'icon' => 'info-circle'
        ]
    ];

    if (!isset($types[$type])) {
        $type = 'info';
    }

    $title = $types[$type]['title'];
    $icon = $types[$type]['icon'];
    ?>

    <div class="alert system-alert system-alert-<?= $type ?>
                alert-dismissible fade show"
         role="alert">

        <div class="d-flex align-items-start gap-3">

            <i class="bi bi-<?= $icon ?> alert-icon"
               aria-hidden="true"></i>

            <div>
                <strong class="alert-heading">
                    <?= htmlspecialchars($title) ?>
                </strong>

                <p class="mb-0 mt-1">
                    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>

        </div>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
        </button>

    </div>

    <?php
}
?>