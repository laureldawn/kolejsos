<?php
$pageTitle = 'Confirmation Modal Preview';
$baseUrl = '/kolejsos';
$layoutRole = 'guest';

require_once __DIR__ . '/includes/header.php';
?>

<main class="container py-5">

    <h1>Confirmation Modal Preview</h1>

    <p>Testing reusable confirmation actions.</p>

    <div class="d-flex flex-wrap gap-3">

        <!-- Withdraw complaint -->
        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#confirmationModal"
                data-confirm-title="Withdraw complaint?"
                data-confirm-message="Are you sure you want to withdraw this complaint? Your complaint history will be retained."
                data-confirm-button="Withdraw">

            <i class="bi bi-x-circle me-2"></i>
            Withdraw complaint

        </button>

        <!-- Deactivate category -->
        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#confirmationModal"
                data-confirm-title="Deactivate category?"
                data-confirm-message="This category will no longer be available for new complaints. Existing complaints will be retained."
                data-confirm-button="Deactivate">

            Deactivate category

        </button>

        <!-- Logout -->
        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#confirmationModal"
                data-confirm-title="Log out?"
                data-confirm-message="Are you sure you want to log out of your KolejSOS account?"
                data-confirm-button="Log out">

            Log out

        </button>

    </div>

</main>

<?php
require_once __DIR__ . '/includes/confirmation_modal.php';
require_once __DIR__ . '/includes/footer.php';
?>