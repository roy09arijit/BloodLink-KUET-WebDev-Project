<?php
/* ============================================================
   FILE: includes/header.php
   PURPOSE: Navbar — include at top of every public page
   ============================================================ */
// Determine base path depth for links
$base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="BloodLink KUET — Connect with verified blood donors in the KUET community. Fast, free, and reliable.">
  <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — ' : '' ?>BloodLink KUET</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
  <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-danger sticky-top shadow-sm" id="main-navbar">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= $base ?>index.php">
      <div class="bg-white p-1 rounded-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; box-shadow: 0 2px 4px rgba(0,0,0,0.08);">
        <img src="<?= $base ?>assets/images/logo.png" alt="KUET Logo" class="img-fluid" style="max-height: 100%; object-fit: contain;">
      </div>
      <span>BloodLink <span class="text-white-50">KUET</span></span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
            aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>" href="<?= $base ?>index.php">
            <i class="ti ti-home"></i> Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']), ['donors.php','search.php']) ? 'active' : '' ?>" href="<?= $base ?>donors.php">
            <i class="ti ti-users"></i> Donors
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'hospitals.php' ? 'active' : '' ?>" href="<?= $base ?>hospitals.php">
            <i class="ti ti-building-hospital"></i> Hospitals
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'register.php' ? 'active' : '' ?>" href="<?= $base ?>register.php">
            <i class="ti ti-user-plus"></i> Register
          </a>
        </li>
      </ul>
      <a href="<?= $base ?>register.php" class="btn btn-light text-danger fw-bold ms-lg-3 px-3">
        <i class="ti ti-droplet"></i> Donate Blood
      </a>
    </div>
  </div>
</nav>
