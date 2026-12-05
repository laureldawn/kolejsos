<?php
// Reusable empty state interface.
// Receives an icon, title and description.
// Does not perform database operations.

function renderEmptyState($icon, $title, $message)
{
    $allowedIcons = [
        'clipboard',
        'search',
        'tags',
        'clock-history',
        'inbox',
        'image'
    ];

    if (!in_array($icon, $allowedIcons, true)) {
        $icon = 'inbox';
    }
    ?>

    <div class="empty-state">

        <div class="empty-state-icon">
            <i class="bi bi-<?= $icon ?>"
               aria-hidden="true"></i>
        </div>

        <h3 class="empty-state-title">
            <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>
        </h3>

        <p class="empty-state-message">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>

    </div>

    <?php
}
?>