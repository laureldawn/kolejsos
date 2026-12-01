<?php
// Reusable confirmation interface.
// Does not perform database operations.
?>

<div class="modal fade"
     id="confirmationModal"
     tabindex="-1"
     aria-describedby="confirmationMessage"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content confirmation-modal">

            <div class="modal-header">
                <h5 class="modal-title" id="confirmationTitle">
                    Confirm action
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>

            <div class="modal-body">

                <div class="confirmation-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>

                <p id="confirmationMessage">
                    Are you sure you want to continue?
                </p>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn confirmation-cancel"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="button"
                        class="btn confirmation-submit"
                        id="confirmationButton">
                    Confirm
                </button>

            </div>

        </div>

    </div>

</div>