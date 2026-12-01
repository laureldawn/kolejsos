<?php
$pageTitle = 'Loading State Preview';
$baseUrl = '/kolejsos';
$layoutRole = 'guest';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/loading_state.php';
?>

<main class="container py-5">

    <h1>Loading State Preview</h1>

    <p class="mb-4">
        Testing reusable loading indicators.
    </p>

    <!-- Complaint loading state -->
    <div class="card mb-4">

        <?php
        renderLoadingState(
            'Loading complaints...',
            'Please wait while we retrieve your complaints.'
        );
        ?>

    </div>

    <!-- Complaint details loading state -->
    <div class="card mb-4">

        <?php
        renderLoadingState(
            'Loading complaint details...',
            'Please wait while we retrieve the information.'
        );
        ?>

    </div>

    <!-- Loading buttons -->
    <div class="card p-4 mb-4">

        <h3 class="mb-4">Loading buttons</h3>

        <div class="d-flex flex-wrap gap-3">

            <button type="button"
                    class="btn btn-primary btn-loading"
                    disabled>

                <span class="spinner-border"
                      aria-hidden="true"></span>

                Submitting complaint...

            </button>

            <button type="button"
                    class="btn btn-primary btn-loading"
                    disabled>

                <span class="spinner-border"
                      aria-hidden="true"></span>

                Applying filters...

            </button>

            <button type="button"
                    class="btn btn-primary btn-loading"
                    disabled>

                <span class="spinner-border"
                      aria-hidden="true"></span>

                Saving changes...

            </button>

        </div>

    </div>

</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>