
<?php
// Shared page footer.
// Receives the base URL and loads common JavaScript.
// No database operations are performed.

$baseUrl = $baseUrl ?? '/kolejsos';
?>

<footer class="main-footer text-center">

    <div class="container">

        <h5 class="fw-bold">
            <i class="bi bi-tools me-2"></i>
            KolejSOS
        </h5>

        <p class="mb-2">
            Residential College Maintenance Reporting
            and Tracking System
        </p>

        <p class="mb-2">
            Universiti Malaysia Sarawak (UNIMAS)
        </p>

        <hr>

        <p class="small mb-0">
            KMK3393 Web Programming |
            Semester 1, 2026/2027
        </p>

    </div>

</footer>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<!-- Shared JavaScript -->
<script src="<?= htmlspecialchars($baseUrl) ?>/assets/js/app.js">
</script>

</body>
</html>
