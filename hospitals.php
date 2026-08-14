<?php
/* ============================================================
   FILE: hospitals.php
   PURPOSE: Public hospital & blood bank listing
   VERSION: 2.0
   ============================================================ */

require_once 'includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$page_title = 'Hospitals & Blood Banks';

$filter_area = trim($_GET['area']   ?? '');
$bank_only   = isset($_GET['bank']) ? 1 : 0;

$sql    = "SELECT * FROM hospitals WHERE 1=1";
$params = [];
$types  = '';

if ($filter_area !== '') {
    $sql    .= " AND area = ?";
    $params[] = $filter_area;
    $types   .= 's';
}
if ($bank_only) {
    $sql .= " AND has_blood_bank = 1";
}
$sql .= " ORDER BY has_blood_bank DESC, name ASC";

$stmt = mysqli_prepare($conn, $sql);
if ($params) mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$count  = mysqli_num_rows($result);

require_once 'includes/header.php';
?>

<div class="container py-5">

  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
      <h1 class="fw-bold mb-1" style="font-family:'Outfit',sans-serif;letter-spacing:-0.03em;">
        <span class="text-gradient-red">🏥 Hospitals &amp; Blood Banks</span>
      </h1>
      <p style="color:var(--text-muted);" class="small mb-0">Khulna region — KUET area facilities</p>
    </div>
  </div>

  <!-- Quick filter tabs -->
  <div class="d-flex gap-2 mb-4">
    <a href="hospitals.php<?= $filter_area ? '?area=' . urlencode($filter_area) : '' ?>"
       class="btn btn-sm <?= !$bank_only ? 'btn-danger' : 'btn-outline-danger' ?> rounded-pill px-4 fw-bold">
      All Facilities
    </a>
    <a href="hospitals.php?bank=1<?= $filter_area ? '&area=' . urlencode($filter_area) : '' ?>"
       class="btn btn-sm <?= $bank_only ? 'btn-danger' : 'btn-outline-danger' ?> rounded-pill px-4 fw-bold d-flex align-items-center gap-1">
      <i class="ti ti-droplet"></i> Blood Banks Only
    </a>
  </div>

  <!-- Filters -->
  <div class="card border-0 shadow-sm rounded-3 mb-5" style="background:var(--bg-section);">
    <div class="card-body p-4">
      <form method="GET" action="hospitals.php" class="row g-3 align-items-end">
        <?php if ($bank_only): ?>
          <input type="hidden" name="bank" value="1">
        <?php endif; ?>

        <div class="col-md-6">
          <label class="form-label">Filter by Area</label>
          <select name="area" class="form-select" style="border-color:var(--border);">
            <option value="">All Areas</option>
            <?php
            $h_areas = mysqli_query($conn, "SELECT DISTINCT area FROM hospitals ORDER BY area");
            while ($row = mysqli_fetch_assoc($h_areas)) {
                $a   = htmlspecialchars($row['area']);
                $sel = ($filter_area === $a) ? 'selected' : '';
                echo "<option value=\"$a\" $sel>$a</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-3 col-6">
          <button type="submit" class="btn btn-danger w-100 fw-semibold py-2">Apply Filter</button>
        </div>
        <div class="col-md-3 col-6">
          <a href="hospitals.php" class="btn btn-outline-secondary w-100 py-2">Clear All</a>
        </div>
      </form>
    </div>
  </div>

  <p style="color:var(--text-muted);" class="small mb-4">
    Showing <strong style="color:var(--text-primary);"><?= $count ?></strong> facilit<?= $count !== 1 ? 'ies' : 'y' ?>
    <?= $bank_only ? "· <span class='text-danger fw-bold'>Blood banks only</span>" : '' ?>
  </p>

  <!-- Hospital list -->
  <?php if ($count === 0): ?>
    <div class="empty-state py-5">
      <div class="empty-icon">🏥</div>
      <h5 class="fw-bold" style="font-family:'Outfit',sans-serif;">No facilities found</h5>
      <p class="text-muted small">Try adjusting your area filter.</p>
      <a href="hospitals.php" class="btn btn-outline-danger btn-sm rounded-pill px-4 mt-2">Clear filters</a>
    </div>
  <?php else: ?>
    <div class="row g-4" id="hosp-list">
      <?php while ($h = mysqli_fetch_assoc($result)):
          $has_bank = (bool) $h['has_blood_bank'];
      ?>
        <div class="col-lg-6 reveal">
          <div class="hospital-card h-100 p-4">
            <div class="d-flex align-items-start gap-4">
              <div class="hospital-icon">
                 <i class="ti ti-building-hospital"></i>
              </div>

              <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start mb-2 gap-2 flex-wrap">
                  <h5 class="fw-bold mb-0" style="font-family:'Outfit',sans-serif;"><?= htmlspecialchars($h['name']) ?></h5>
                  <span class="badge <?= $has_bank ? 'bg-success' : 'bg-secondary' ?> rounded-pill px-3 py-2 fs-6">
                    <?= $has_bank ? '🩸 Has Blood Bank' : 'No Blood Bank' ?>
                  </span>
                </div>
                
                <div style="color:var(--text-muted);font-size:.9rem;" class="mb-3">
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="ti ti-map-pin"></i>
                    <?= htmlspecialchars($h['address']) ?> 
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <i class="ti ti-map"></i>
                    Zone: <strong style="color:var(--text-primary);"><?= htmlspecialchars($h['area']) ?></strong>
                  </div>
                </div>

                <div class="d-flex gap-2 flex-wrap mt-auto">
                  <?php if ($h['phone']): ?>
                    <a href="tel:<?= htmlspecialchars($h['phone']) ?>" class="btn-call py-2 px-4">
                      <i class="ti ti-phone"></i> <?= htmlspecialchars($h['phone']) ?>
                    </a>
                  <?php endif; ?>
                  
                  <?php 
                    $map_query = urlencode($h['name'] . ', ' . $h['address'] . ', Khulna'); 
                  ?>
                  <a href="https://www.google.com/maps/search/?api=1&query=<?= $map_query ?>" 
                     target="_blank" rel="noopener" 
                     class="btn btn-outline-secondary d-flex align-items-center gap-2 px-3 fw-semibold py-2" style="border-radius:.5rem;">
                    <i class="ti ti-map-2"></i> View on Map
                  </a>
                </div>
              </div>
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
