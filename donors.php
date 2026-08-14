<?php
/* ============================================================
   FILE: donors.php
   PURPOSE: Public donor directory — filterable by blood group,
            area, and availability. No login required.
   ============================================================ */
require_once 'includes/db.php';
$page_title = 'Blood Donors';

$allowed_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

$filter_bg   = trim($_GET['blood_group'] ?? '');
$filter_area = trim($_GET['area']        ?? '');
$avail_only  = isset($_GET['available']) ? 1 : 0;

if ($filter_bg && !in_array($filter_bg, $allowed_groups)) $filter_bg = '';

$sql    = "SELECT * FROM donors WHERE 1=1";
$params = [];
$types  = '';

if ($filter_bg !== '') {
    $sql    .= " AND blood_group = ?";
    $params[] = $filter_bg;
    $types   .= 's';
}
if ($filter_area !== '') {
    $sql    .= " AND area = ?";
    $params[] = $filter_area;
    $types   .= 's';
}
if ($avail_only) {
    $sql .= " AND is_available = 1";
}
$sql .= " ORDER BY is_available DESC, created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($params) mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$count  = mysqli_num_rows($result);

require_once 'includes/header.php';
?>

<div class="container py-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="fw-bold mb-0"><i class="ti ti-users text-danger"></i> Blood Donors</h2>
      <p class="text-muted small mb-0">KUET community donor directory</p>
    </div>
    <a href="register.php" class="btn btn-danger btn-sm fw-semibold">
      <i class="ti ti-user-plus"></i> Register as Donor
    </a>
  </div>

  <!-- Blood group quick filter buttons (JS-powered) -->
  <div class="d-flex flex-wrap gap-2 mb-3 justify-content-center" id="blood-filters">
    <?php
    $allActive = ($filter_bg === '') ? 'active' : '';
    echo "<a href='donors.php" . ($filter_area ? "?area=" . urlencode($filter_area) : '') . ($avail_only ? ($filter_area ? '&' : '?') . 'available=1' : '') . "' class='blood-filter-btn $allActive'>All</a>";
    foreach ($allowed_groups as $g):
        $active = ($filter_bg === $g) ? 'active' : '';
        $href = "donors.php?blood_group=" . urlencode($g)
              . ($filter_area ? "&area=" . urlencode($filter_area) : '')
              . ($avail_only ? "&available=1" : '');
    ?>
      <a href="<?= $href ?>" class="blood-filter-btn <?= $active ?>"><?= $g ?></a>
    <?php endforeach; ?>
  </div>

  <!-- Filter card -->
  <div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
      <form method="GET" action="donors.php" class="row g-2 align-items-end" id="donor-filter-form">
        <?php if ($filter_bg): ?>
          <input type="hidden" name="blood_group" value="<?= htmlspecialchars($filter_bg) ?>">
        <?php endif; ?>

        <div class="col-md-4 col-6">
          <label class="form-label small fw-semibold mb-1">Area</label>
          <select name="area" class="form-select form-select-sm" id="filter-area">
            <option value="">All Areas</option>
            <?php
            $areas = mysqli_query($conn, "SELECT area_name FROM areas ORDER BY area_name");
            while ($row = mysqli_fetch_assoc($areas)) {
                $a   = htmlspecialchars($row['area_name']);
                $sel = ($filter_area === $a) ? 'selected' : '';
                echo "<option value=\"$a\" $sel>$a</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-3 col-6">
          <div class="form-check ms-1 mt-4">
            <input class="form-check-input" type="checkbox" name="available" id="avail_chk"
                   <?= $avail_only ? 'checked' : '' ?>>
            <label class="form-check-label small" for="avail_chk">Available only</label>
          </div>
        </div>

        <div class="col-md-2 col-6">
          <button type="submit" class="btn btn-danger btn-sm w-100">Filter</button>
        </div>
        <div class="col-md-2 col-6">
          <a href="donors.php" class="btn btn-outline-secondary btn-sm w-100">Clear</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Count -->
  <p class="text-muted small mb-3">
    Showing <strong><?= $count ?></strong> donor<?= $count !== 1 ? 's' : '' ?>
    <?= $filter_bg   ? "· Blood group: <strong>$filter_bg</strong>"                            : '' ?>
    <?= $filter_area ? "· Area: <strong>" . htmlspecialchars($filter_area) . "</strong>"        : '' ?>
    <?= $avail_only  ? "· <span class='text-success fw-semibold'>Available only</span>"         : '' ?>
  </p>

  <!-- Donor grid -->
  <?php if ($count === 0): ?>
    <div class="text-center py-5 text-muted">
      <div class="fs-1 mb-3">🔍</div>
      <p class="mb-1">No donors match your filters.</p>
      <a href="donors.php" class="btn btn-outline-danger btn-sm mt-1">Clear all filters</a>
    </div>
  <?php else: ?>
    <div class="row g-3" id="all-donors">
      <?php while ($d = mysqli_fetch_assoc($result)):
          $available = (bool) $d['is_available'];
          $words     = explode(' ', $d['name']);
          $initials  = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
      ?>
        <div class="col-lg-4 col-md-6 reveal">
          <div class="card h-100 donor-card border-0 shadow-sm rounded-3 <?= $available ? '' : 'opacity-75' ?>">
            <div class="card-body pb-2">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle bg-danger bg-opacity-10 text-danger fw-bold
                            d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:46px;height:46px;font-size:14px">
                  <?= $initials ?>
                </div>
                <div class="flex-grow-1 overflow-hidden">
                  <h6 class="mb-0 fw-semibold text-truncate"><?= htmlspecialchars($d['name']) ?></h6>
                  <small class="text-muted">📍 <?= htmlspecialchars($d['area']) ?></small>
                </div>
                <span class="badge bg-danger rounded-pill fs-6 px-3">
                  <?= htmlspecialchars($d['blood_group']) ?>
                </span>
              </div>

              <?php if ($d['last_donated']): ?>
                <p class="small text-muted mb-0">🗓 Last donated: <?= date('d M Y', strtotime($d['last_donated'])) ?></p>
              <?php endif; ?>
            </div>

            <div class="card-footer bg-transparent pt-2 pb-3 px-3 d-flex gap-2 align-items-center">
              <span class="badge <?= $available ? 'bg-success' : 'bg-secondary' ?> me-auto">
                <?= $available ? 'Available' : 'Unavailable' ?>
              </span>
              <?php if ($available): ?>
                <a href="tel:<?= htmlspecialchars($d['phone']) ?>" class="btn btn-outline-danger btn-sm">
                  📞 <?= htmlspecialchars($d['phone']) ?>
                </a>
              <?php else: ?>
                <span class="text-muted small">Not available now</span>
              <?php endif; ?>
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
