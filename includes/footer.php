<?php
/* ============================================================
   FILE: includes/footer.php
   PURPOSE: Footer + Bootstrap JS — include on every public page
   ============================================================ */
$base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
?>
    <footer class="bg-white border-top mt-5 py-4 text-center text-muted small">
      <div class="container">
        <p class="mb-2">
          <span class="blood-pulse">🩸</span>
          <strong class="text-danger">BloodLink KUET</strong> &mdash; Saving lives one donation at a time.
        </p>
        <p class="mb-0">
          <a href="<?= $base ?>donors.php"    class="text-muted text-decoration-none me-2">Donors</a>
          <a href="<?= $base ?>hospitals.php" class="text-muted text-decoration-none me-2">Hospitals</a>
          <a href="<?= $base ?>register.php"  class="text-muted text-decoration-none me-2">Register</a>
          <a href="<?= $base ?>login.php"     class="text-muted text-decoration-none">Admin</a>
        </p>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= $base ?>assets/js/main.js"></script>
  </body>
</html>
