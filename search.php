<?php
/* ============================================================
   FILE: search.php
   PURPOSE: Blood donor search — GET params: ?blood_group=A+&area=Boyra
   ============================================================ */

require_once 'includes/db.php';
$page_title = 'Search Donors';

$allowed_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
$blood_group    = isset($_GET['blood_group']) ? trim($_GET['blood_group']) : '';
$area           = isset($_GET['area'])        ? trim($_GET['area'])        : '';

if ($blood_group && !in_array($blood_group, $allowed_groups)) $blood_group = '';

// Build prepared statement
$sql    = "SELECT * FROM donors WHERE is_available = 1";
$params = [];
$types  = '';

if ($blood_group !== '') {
    $sql    .= " AND blood_group = ?";
    $params[] = $blood_group;
    $types   .= 's';
}
if ($area !== '') {
    $sql    .= " AND area = ?";
    $params[] = $area;
    $types   .= 's';
}
$sql .= " ORDER BY created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$count  = mysqli_num_rows($result);

require_once 'includes/header.php';
?>

<div class="container py-5">

  <!-- Search bar -->
  <div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body p-4">
      <h2 class="h5 fw-bold mb-3"><i class="ti ti-search text-danger"></i> Search Blood Donors</h2>
      <form action="search.php" method="GET" class="row g-2 align-items-end" id="search-form">
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Blood Group</label>
          <select name="blood_group" class="form-select" id="search-blood-group">
            <option value="">All Blood Groups</option>
            <?php foreach ($allowed_groups as $g): ?>
              <option value="<?= $g ?>" <?= ($g === $blood_group) ? 'selected' : '' ?>><?= $g ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label fw-semibold small">Area</label>
          <select name="area" class="form-select" id="search-area">
            <option value="">All Areas</option>
            <?php
            $areas = mysqli_query($conn, "SELECT area_name FROM areas ORDER BY area_name");
            while ($row = mysqli_fetch_assoc($areas)):
                $a   = htmlspecialchars($row['area_name']);
                $sel = ($a === htmlspecialchars($area)) ? 'selected' : '';
            ?>
              <option value="<?= $a ?>" <?= $sel ?>><?= $a ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-md-2">
          <button type="submit" class="btn btn-danger w-100 fw-semibold">
            <i class="ti ti-search"></i> Search
          </button>
        </div>
        <div class="col-md-2">
          <a href="search.php" class="btn btn-outline-secondary w-100">Clear</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Results header -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h5 fw-semibold mb-0">
      <?php if ($blood_group || $area): ?>
        Results for
        <?= $blood_group ? "<span class='badge bg-danger'>$blood_group</span>" : '' ?>
        <?= $area ? " in <strong>" . htmlspecialchars($area) . "</strong>" : '' ?>
      <?php else: ?>
        All Available Donors
      <?php endif; ?>
    </h2>
    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">
      <?= $count ?> donor<?= $count !== 1 ? 's' : '' ?> found
    </span>
  </div>

  <!-- Results grid -->
  <?php if ($count === 0): ?>
    <div class="text-center py-5 text-muted">
      <div class="fs-1 mb-3">🔍</div>
      <p>No available donors match your search.</p>
      <a href="search.php" class="btn btn-outline-danger btn-sm">Clear filters</a>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php while ($d = mysqli_fetch_assoc($result)):
          $words    = explode(' ', $d['name']);
          $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
      ?>
        <div class="col-lg-4 col-md-6 reveal">
          <div class="card donor-card h-100 shadow-sm border-0 rounded-3">
            <div class="card-body">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle bg-danger bg-opacity-10 text-danger fw-bold
                            d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:46px;height:46px;font-size:14px">
                  <?= $initials ?>
                </div>
                <div class="flex-grow-1">
                  <h6 class="mb-0 fw-semibold"><?= htmlspecialchars($d['name']) ?></h6>
                  <small class="text-muted">📍 <?= htmlspecialchars($d['area']) ?></small>
                </div>
                <span class="badge bg-danger fs-6 px-3 py-2 rounded-pill">
                  <?= htmlspecialchars($d['blood_group']) ?>
                </span>
              </div>
              <?php if ($d['last_donated']): ?>
                <p class="small text-muted mb-0">
                  🗓 Last donated: <?= date('d M Y', strtotime($d['last_donated'])) ?>
                </p>
              <?php endif; ?>
            </div>
            <div class="card-footer bg-transparent border-top-0 pt-0 pb-3 px-3">
              <a href="tel:<?= htmlspecialchars($d['phone']) ?>" class="btn btn-outline-danger btn-sm w-100">
                📞 Call — <?= htmlspecialchars($d['phone']) ?>
              </a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>

</div>

<?php
mysqli_stmt_close($stmt);
require_once 'includes/footer.php';
?>
