<?php
$pageTitle = 'Empty State Preview';
$baseUrl = '/kolejsos';
$layoutRole = 'guest';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/empty_state.php';
?>

<main class="container py-5">

    <h1>Empty State Preview</h1>

    <p class="mb-4">
        Testing reusable empty state components.
    </p>

    <!-- No complaints -->
    <div class="card mb-4">

        <?php
        renderEmptyState(
            'clipboard',
            'No complaints yet',
            'You have not submitted any maintenance complaints.'
        );
        ?>

        <div class="empty-state-actions">
            <button type="button"
                    class="btn btn-primary"
                    disabled>
                Submit a complaint
            </button>
        </div>

    </div>

    <!-- No search results -->
    <div class="card mb-4">

        <?php
        renderEmptyState(
            'search',
            'No matching complaints',
            'Try adjusting your search or filter selections.'
        );
        ?>

        <div class="empty-state-actions">
            <button type="button"
                    class="btn btn-primary"
                    disabled>
                Reset filters
            </button>
        </div>

    </div>

    <!-- No categories -->
    <div class="card mb-4">

        <?php
        renderEmptyState(
            'tags',
            'No categories available',
            'There are currently no categories to display.'
        );
        ?>

    </div>

    <!-- No complaint history -->
    <div class="card mb-4">

        <?php
        renderEmptyState(
            'clock-history',
            'No updates yet',
            'Complaint updates will appear here when available.'
        );
        ?>

    </div>

</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>