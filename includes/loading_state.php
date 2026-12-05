<?php
// Reusable loading indicator.
// Receives a title and message.
// Does not perform database operations.

function renderLoadingState(
    $title = 'Loading...',
    $message = 'Please wait.'
) {
    ?>

    <div class="loading-state"
         role="status"
         aria-live="polite">

        <div class="spinner-border loading-spinner"
             aria-hidden="true">
        </div>

        <h3 class="loading-state-title">
            <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>
        </h3>

        <p class="loading-state-message">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>

    </div>

    <?php
}
?>