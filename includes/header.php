<?php
/* ============================================================
   FILE: includes/header.php
   PURPOSE: Navbar + <head> — included on every public page v2.0
   ============================================================ */
if (!function_exists('csrf_token')) {
    function csrf_token() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}
$base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="BloodLink KUET — Connect with verified blood donors in the KUET community. Fast, free, and reliable.">
  <meta name="theme-color" content="#c1121f">
  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — ' : '' ?>BloodLink KUET</title>

  <!-- Preconnect -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <!-- Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap">

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

  <!-- Tabler Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">

  <script>
    // Apply saved theme before render to prevent flash
    (function() {
      const t = localStorage.getItem('bl-theme') || 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
</head>
<body>

<!-- ── Urgency Blood Request Modal ── -->
<div class="modal fade" id="urgencyModal" tabindex="-1" aria-labelledby="urgencyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <div>
          <h5 class="modal-title fw-bold" id="urgencyModalLabel">
            🆘 Request Blood Urgently
          </h5>
          <p class="text-muted small mb-0">Fill this form and we'll alert nearby donors.</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-3">
        <form id="urgency-form">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Your Name *</label>
              <input type="text" name="requester_name" class="form-control" placeholder="Full name" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Phone *</label>
              <input type="tel" name="phone" class="form-control" placeholder="01XXXXXXXXX" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Blood Group Needed *</label>
              <select name="blood_group" class="form-select" required>
                <option value="">Select…</option>
                <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g): ?>
                  <option value="<?= $g ?>"><?= $g ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Urgency Level *</label>
              <select name="urgency" class="form-select" required>
                <option value="critical">🔴 Critical — Need in &lt;2 hours</option>
                <option value="urgent" selected>🟠 Urgent — Today</option>
                <option value="normal">🟢 Normal — Within 2-3 days</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Hospital / Location</label>
              <input type="text" name="hospital" class="form-control" placeholder="Hospital name or location">
            </div>
            <div class="col-12">
              <label class="form-label">Additional Message</label>
              <textarea name="message" class="form-control" rows="2" placeholder="Any additional details…"></textarea>
            </div>
          </div>
          <div class="d-grid mt-4">
            <button type="submit" class="btn btn-danger fw-semibold py-2">
              <i class="ti ti-send"></i> Send Request
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ── Donor Profile Modal ── -->
<div class="modal fade" id="donorModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-1">
        <div class="d-flex align-items-center gap-3">
          <div class="donor-avatar" id="modal-initials" style="width:52px;height:52px;font-size:1.1rem;border:2px solid var(--crimson);">?</div>
          <div>
            <h5 class="mb-0 fw-bold" id="modal-name">—</h5>
            <small class="text-muted" id="modal-area"></small>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="blood-badge" id="modal-blood-badge">—</span>
          <span class="badge" id="modal-status">—</span>
        </div>
        <table class="table table-sm">
          <tr>
            <td class="text-muted small fw-semibold" style="width:130px">Last Donated</td>
            <td class="small" id="modal-donated">—</td>
          </tr>
        </table>
      </div>
      <div class="modal-footer border-0 gap-2 justify-content-start">
        <a href="#" class="btn-whatsapp" id="modal-wa-btn" target="_blank" rel="noopener">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="white"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M11.999 0C5.373 0 0 5.373 0 12c0 2.117.555 4.102 1.523 5.824L0 24l6.334-1.507A11.945 11.945 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.808 9.808 0 01-5.001-1.369l-.358-.214-3.76.894.948-3.657-.233-.375A9.795 9.795 0 012.182 12C2.182 6.57 6.57 2.182 12 2.182S21.818 6.57 21.818 12 17.43 21.818 12 21.818z"/></svg>
          WhatsApp
        </a>
        <a href="#" class="btn-call" id="modal-call-btn">
          <i class="ti ti-phone"></i> Call
        </a>
      </div>
    </div>
  </div>
</div>

<!-- ── Main Navbar ── -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm" id="main-navbar">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= $base ?>index.php">
      <div class="bg-white p-1 rounded-2 d-flex align-items-center justify-content-center"
           style="width:36px;height:36px;box-shadow:0 2px 6px rgba(0,0,0,.15);">
        <img src="<?= $base ?>assets/images/logo.png" alt="KUET Logo" class="img-fluid"
             style="max-height:100%;object-fit:contain;">
      </div>
      <span>BloodLink <span class="text-white-50" style="font-weight:400">KUET</span></span>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#navMenu" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-1">
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>"
             href="<?= $base ?>index.php">
            <i class="ti ti-home"></i> Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']), ['donors.php','search.php']) ? 'active' : '' ?>"
             href="<?= $base ?>donors.php">
            <i class="ti ti-users"></i> Donors
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'hospitals.php' ? 'active' : '' ?>"
             href="<?= $base ?>hospitals.php">
            <i class="ti ti-building-hospital"></i> Hospitals
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'register.php' ? 'active' : '' ?>"
             href="<?= $base ?>register.php">
            <i class="ti ti-user-plus"></i> Register
          </a>
        </li>
      </ul>

      <div class="d-flex align-items-center gap-2 ms-lg-3">
        <!-- Dark Mode Toggle -->
        <button id="dark-toggle" title="Toggle dark mode" aria-label="Toggle dark mode">
          <i class="ti ti-moon"></i>
        </button>

        <!-- Urgency Request CTA -->
        <button class="btn-urgency" data-bs-toggle="modal" data-bs-target="#urgencyModal" id="btn-request-blood">
          🆘 Request Blood
        </button>

        <!-- Donate CTA -->
        <a href="<?= $base ?>register.php" class="btn btn-light text-danger fw-bold px-3" style="border-radius:2rem;">
          <i class="ti ti-droplet"></i> Donate
        </a>
      </div>
    </div>
  </div>
</nav>

