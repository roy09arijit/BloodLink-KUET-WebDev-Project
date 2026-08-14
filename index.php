<?php
/* ============================================================
   FILE: index.php
   PURPOSE: Home page — hero search form + stats + recent donors
   ============================================================ */

require_once 'includes/db.php';

$page_title = 'Home';

// Stats
$total_donors    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM donors"))[0];
$avail_donors    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM donors WHERE is_available = 1"))[0];
$total_hospitals = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM hospitals"))[0];

// 6 most recent available donors
$recent_result = mysqli_query($conn, "SELECT * FROM donors WHERE is_available = 1 ORDER BY created_at DESC LIMIT 6");

// All areas for search form
$areas_result = mysqli_query($conn, "SELECT area_name FROM areas ORDER BY area_name");

require_once 'includes/header.php';
?>

<!-- HERO -->
<section class="hero-section text-white" id="hero-section">
  <div class="container py-5 text-center">
    <div class="d-flex justify-content-center align-items-center gap-3 mb-4 flex-wrap">
      <div class="bg-white p-2 rounded-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
        <img src="assets/images/logo.png" alt="KUET Logo" class="img-fluid" style="max-height: 100%; object-fit: contain;">
      </div>
      <div class="text-start">
        <div class="text-uppercase small fw-semibold opacity-75 mb-1" style="letter-spacing:1.5px;font-size:.8rem">
          Khulna University of Engineering &amp; Technology
        </div>
        <h1 class="fw-bold display-5 mb-0">
          <i class="ti ti-droplet-filled blood-pulse" aria-hidden="true" style="opacity:.9"></i>
          BloodLink KUET
        </h1>
      </div>
    </div>
    <p class="lead mb-4 opacity-75">Connect with verified blood donors in the KUET community — fast, free, and reliable.</p>

    <form action="search.php" method="GET" class="d-flex flex-wrap justify-content-center gap-2" id="hero-search-form">
      <select name="blood_group" class="form-select w-auto" id="hero-blood-group">
        <option value="">Blood Group</option>
        <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g): ?>
          <option value="<?= $g ?>"><?= $g ?></option>
        <?php endforeach; ?>
      </select>

      <select name="area" class="form-select w-auto" id="hero-area">
        <option value="">Select Area</option>
        <?php
        $areas_res2 = mysqli_query($conn, "SELECT area_name FROM areas ORDER BY area_name");
        while ($row = mysqli_fetch_assoc($areas_res2)):
            $a = htmlspecialchars($row['area_name']);
        ?>
          <option value="<?= $a ?>"><?= $a ?></option>
        <?php endwhile; ?>
      </select>

      <button type="submit" class="btn btn-light text-danger fw-semibold px-4" id="btn-search">
        <i class="ti ti-search" aria-hidden="true"></i> Search Donors
      </button>
    </form>
  </div>
</section>

<!-- STATS -->
<section class="bg-white border-bottom py-4 shadow-sm">
  <div class="container">
    <div class="row text-center g-3 stats stagger-children">
      <div class="col-4 stat-item reveal">
        <div class="fw-bold fs-3 text-danger counter" data-target="<?= $total_donors ?>" id="stat-donors"><?= $total_donors ?></div>
        <div class="text-muted small">Registered Donors</div>
      </div>
      <div class="col-4 stat-item reveal">
        <div class="fw-bold fs-3 text-danger counter" data-target="<?= $avail_donors ?>" id="stat-avail"><?= $avail_donors ?></div>
        <div class="text-muted small">Available Now</div>
      </div>
      <div class="col-4 stat-item reveal">
        <div class="fw-bold fs-3 text-danger counter" data-target="<?= $total_hospitals ?>" id="stat-hosps"><?= $total_hospitals ?></div>
        <div class="text-muted small">Hospitals &amp; Blood Banks</div>
      </div>
    </div>
  </div>
</section>

<!-- RECENT DONORS -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="h5 fw-semibold mb-0">Recently Added Donors</h2>
      <a href="donors.php" class="btn btn-outline-danger btn-sm">View All →</a>
    </div>

    <div class="row g-3">
      <?php if (mysqli_num_rows($recent_result) === 0): ?>
        <p class="text-muted">No donors registered yet. <a href="register.php">Be the first!</a></p>
      <?php else: ?>
        <?php while ($d = mysqli_fetch_assoc($recent_result)):
            $words    = explode(' ', $d['name']);
            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
        ?>
          <div class="col-lg-4 col-md-6 reveal">
            <div class="card donor-card h-100 shadow-sm border-0 rounded-3">
              <div class="card-body d-flex align-items-start gap-3">
                <span class="badge bg-danger rounded-pill d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                      style="width:48px;height:48px;font-size:13px">
                  <?= htmlspecialchars($d['blood_group']) ?>
                </span>
                <div class="flex-grow-1">
                  <h6 class="mb-1 fw-semibold"><?= htmlspecialchars($d['name']) ?></h6>
                  <p class="text-muted small mb-1">📍 <?= htmlspecialchars($d['area']) ?></p>
                  <span class="badge bg-success">Available</span>
                </div>
              </div>
              <div class="card-footer bg-transparent border-top-0 pt-0 pb-3 px-3">
                <a href="tel:<?= htmlspecialchars($d['phone']) ?>" class="btn btn-outline-danger btn-sm w-100">
                  📞 <?= htmlspecialchars($d['phone']) ?>
                </a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- WHY BLOODLINK -->
<section class="py-5 bg-white">
  <div class="container">
    <h2 class="h5 fw-semibold text-center mb-4">Why BloodLink KUET?</h2>
    <div class="row g-4 text-center">
      <div class="col-md-4 reveal">
        <div class="p-4 rounded-3 bg-danger bg-opacity-10 h-100">
          <div class="fs-1 mb-3">🩸</div>
          <h6 class="fw-bold">Fast &amp; Free</h6>
          <p class="text-muted small mb-0">Connect with donors instantly, no fees, no delays.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="p-4 rounded-3 bg-danger bg-opacity-10 h-100">
          <div class="fs-1 mb-3">✅</div>
          <h6 class="fw-bold">Verified Community</h6>
          <p class="text-muted small mb-0">All donors are verified KUET community members.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="p-4 rounded-3 bg-danger bg-opacity-10 h-100">
          <div class="fs-1 mb-3">🏥</div>
          <h6 class="fw-bold">Hospital Directory</h6>
          <p class="text-muted small mb-0">Find nearby hospitals and blood banks instantly.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
