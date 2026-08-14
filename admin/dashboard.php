<?php
/* ============================================================
   FILE: admin/dashboard.php
   PURPOSE: Admin home — stats + blood group breakdown + recent donors
   ============================================================ */

session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once '../includes/db.php';

// Stats
$total_donors    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM donors"))[0];
$avail_donors    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM donors WHERE is_available = 1"))[0];
$total_hospitals = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM hospitals"))[0];
$total_areas     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM areas"))[0];

// Blood group breakdown
$bg_result = mysqli_query($conn,
    "SELECT blood_group, COUNT(*) AS cnt FROM donors GROUP BY blood_group ORDER BY cnt DESC"
);

// 10 most recent donors
$recent = mysqli_query($conn, "SELECT * FROM donors ORDER BY created_at DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — BloodLink Admin</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body { background: #f8f9fa; }
    .admin-sidebar { background: #dc3545; min-height: 100vh; }
  </style>
</head>
<body>

<nav class="navbar navbar-dark bg-danger px-4 shadow-sm sticky-top">
  <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="dashboard.php">
    <div class="bg-white p-1 rounded-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; box-shadow: 0 2px 4px rgba(0,0,0,0.08);">
      <img src="../assets/images/logo.png" alt="KUET Logo" class="img-fluid" style="max-height: 100%; object-fit: contain;">
    </div>
    <span>BloodLink <span class="text-white-50">Admin</span></span>
  </a>
  <div class="d-flex align-items-center gap-3">
    <div class="d-none d-md-flex gap-2">
      <a href="dashboard.php"       class="btn btn-outline-light btn-sm active">Dashboard</a>
      <a href="manage_donors.php"   class="btn btn-outline-light btn-sm">Donors</a>
      <a href="manage_hospitals.php" class="btn btn-outline-light btn-sm">Hospitals</a>
      <a href="manage_areas.php"    class="btn btn-outline-light btn-sm">Areas</a>
    </div>
    <span class="text-white small d-none d-md-inline">
      👤 <?= htmlspecialchars($_SESSION['admin_name']) ?>
    </span>
    <a href="../logout.php" class="btn btn-light text-danger btn-sm fw-semibold">Logout</a>
  </div>
</nav>

<div class="container-fluid py-4 px-4">

  <div class="mb-4">
    <h4 class="fw-bold mb-0">Admin Dashboard</h4>
    <p class="text-muted small mb-0">BloodLink KUET — Manage donors, hospitals &amp; areas</p>
  </div>

  <!-- Stat cards -->
  <div class="row g-3 mb-4">
    <?php
    $cards = [
      ['Total Donors',    $total_donors,    'text-danger',  'ti-users',           'manage_donors.php'],
      ['Available Now',   $avail_donors,    'text-success', 'ti-heart-check',     'manage_donors.php?available=1'],
      ['Hospitals',       $total_hospitals, 'text-primary', 'ti-building-hospital','manage_hospitals.php'],
      ['Areas / Zones',   $total_areas,     'text-warning', 'ti-map-pin',         'manage_areas.php'],
    ];
    foreach ($cards as [$label, $val, $cls, $icon, $link]):
    ?>
    <div class="col-6 col-md-3">
      <a href="<?= $link ?>" class="text-decoration-none">
        <div class="card border-0 shadow-sm text-center rounded-3 h-100 stat-card-hover">
          <div class="card-body py-3">
            <i class="ti <?= $icon ?> fs-3 <?= $cls ?> mb-2 d-block" aria-hidden="true"></i>
            <div class="fw-bold fs-2 <?= $cls ?>"><?= $val ?></div>
            <div class="text-muted small"><?= $label ?></div>
          </div>
        </div>
      </a>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="row g-4">

    <!-- Blood group breakdown -->
    <div class="col-md-4">
      <div class="card border-0 shadow-sm rounded-3 h-100">
        <div class="card-body p-4">
          <h6 class="fw-bold mb-3">Donors by Blood Group</h6>
          <?php while ($row = mysqli_fetch_assoc($bg_result)): ?>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge bg-danger px-2" style="min-width:38px"><?= $row['blood_group'] ?></span>
              <div class="progress flex-grow-1 mx-2" style="height:8px">
                <div class="progress-bar bg-danger"
                     style="width:<?= $total_donors > 0 ? round(($row['cnt'] / $total_donors) * 100) : 0 ?>%">
                </div>
              </div>
              <span class="small text-muted"><?= $row['cnt'] ?></span>
            </div>
          <?php endwhile; ?>
        </div>
      </div>
    </div>

    <!-- Recent donors -->
    <div class="col-md-8">
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Recent Donors</h6>
            <a href="manage_donors.php" class="btn btn-danger btn-sm">Manage All →</a>
          </div>
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
              <thead class="table-light">
                <tr><th>Name</th><th>Blood</th><th>Area</th><th>Status</th><th>Registered</th></tr>
              </thead>
              <tbody>
                <?php while ($d = mysqli_fetch_assoc($recent)): ?>
                <tr>
                  <td class="fw-semibold"><?= htmlspecialchars($d['name']) ?></td>
                  <td><span class="badge bg-danger"><?= $d['blood_group'] ?></span></td>
                  <td class="small"><?= htmlspecialchars($d['area']) ?></td>
                  <td>
                    <span class="badge <?= $d['is_available'] ? 'bg-success' : 'bg-secondary' ?>">
                      <?= $d['is_available'] ? 'Available' : 'Unavailable' ?>
                    </span>
                  </td>
                  <td class="text-muted small"><?= date('d M Y', strtotime($d['created_at'])) ?></td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div><!-- /row -->

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
