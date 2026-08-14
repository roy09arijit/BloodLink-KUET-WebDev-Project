<?php
/* ============================================================
   FILE: includes/footer.php
   PURPOSE: Footer + scripts — included on every public page v2.0
   ============================================================ */
$base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
?>

<!-- ── Back to Top Button ── -->
<button id="back-to-top" aria-label="Back to top">
  <i class="ti ti-arrow-up"></i>
</button>

<footer class="mt-5 py-5">
  <div class="container">
    <div class="row gy-4 align-items-start">

      <!-- Brand column -->
      <div class="col-md-4">
        <div class="d-flex align-items-center gap-2 mb-2">
          <div class="bg-danger p-1 rounded-2 d-flex align-items-center justify-content-center"
               style="width:32px;height:32px;">
            <span class="blood-pulse" style="font-size:.85rem;">🩸</span>
          </div>
          <span class="fw-bold text-danger" style="font-family:'Outfit',sans-serif;font-size:1.05rem;">BloodLink KUET</span>
        </div>
        <p class="small mb-3" style="color:var(--text-muted);">
          Connecting the KUET community with verified blood donors — fast, free, and reliable since 2026.
        </p>
        <div class="d-flex gap-2">
          <button class="share-btn btn btn-sm btn-outline-danger rounded-pill"
                  data-url="<?= (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . htmlspecialchars($_SERVER['HTTP_HOST']) . '/' ?>"
                  data-text="Find blood donors fast on BloodLink KUET!">
            <i class="ti ti-share"></i> Share App
          </button>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-6 col-md-2 offset-md-1">
        <h6 class="fw-bold mb-3" style="font-family:'Outfit',sans-serif;font-size:.82rem;text-transform:uppercase;letter-spacing:.5px;">Quick Links</h6>
        <ul class="list-unstyled small">
          <li class="mb-1"><a href="<?= $base ?>index.php">🏠 Home</a></li>
          <li class="mb-1"><a href="<?= $base ?>donors.php">🩸 Donors</a></li>
          <li class="mb-1"><a href="<?= $base ?>hospitals.php">🏥 Hospitals</a></li>
          <li class="mb-1"><a href="<?= $base ?>search.php">🔍 Search</a></li>
        </ul>
      </div>

      <!-- Actions -->
      <div class="col-6 col-md-2">
        <h6 class="fw-bold mb-3" style="font-family:'Outfit',sans-serif;font-size:.82rem;text-transform:uppercase;letter-spacing:.5px;">Actions</h6>
        <ul class="list-unstyled small">
          <li class="mb-1"><a href="<?= $base ?>register.php">✅ Register as Donor</a></li>
          <li class="mb-1"><a href="#" data-bs-toggle="modal" data-bs-target="#urgencyModal">🆘 Request Blood</a></li>
          <li class="mb-1"><a href="<?= $base ?>login.php">🔐 Admin Login</a></li>
        </ul>
      </div>

      <!-- KUET Contact -->
      <div class="col-md-3">
        <h6 class="fw-bold mb-3" style="font-family:'Outfit',sans-serif;font-size:.82rem;text-transform:uppercase;letter-spacing:.5px;">KUET</h6>
        <p class="small mb-1" style="color:var(--text-muted);">
          Khulna University of Engineering &amp; Technology<br>
          Khulna-9203, Bangladesh
        </p>
        <a href="tel:041769468" class="small">📞 041-769468</a>
      </div>

    </div>

    <hr style="border-color:var(--border);margin:2rem 0 1rem;">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <p class="mb-0 small" style="color:var(--text-muted);">
        © <?= date('Y') ?> BloodLink KUET — Built with ❤️ for the KUET community
      </p>
      <p class="mb-0 small" style="color:var(--text-muted);">
        PHP · MySQL · Bootstrap 5
      </p>
    </div>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Main JS -->
<script src="<?= $base ?>assets/js/main.js"></script>
</body>
</html>
