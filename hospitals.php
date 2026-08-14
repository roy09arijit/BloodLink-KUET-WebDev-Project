<?php
/* ============================================================
   FILE: hospitals.php
   PURPOSE: Public hospital & blood bank listing
   ============================================================ */

require_once 'includes/db.php';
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

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="fw-bold mb-0"><i class="ti ti-building-hospital text-danger"></i> Hospitals &amp; Blood Banks</h2>
      <p class="text-muted small mb-0">Khulna region — KUET area facilities</p>
    </div>
  </div>

  <!-- Quick filter tabs -->
  <div class="d-flex gap-2 mb-3">
    <a href="hospitals.php<?= $filter_area ? '?area=' . urlencode($filter_area) : '' ?>"
       class="btn btn-sm <?= !$bank_only ? 'btn-danger' : 'btn-outline-danger' ?>">
      All Hospitals
    </a>
    <a href="hospitals.php?bank=1<?= $filter_area ? '&area=' . urlencode($filter_area) : '' ?>"
       class="btn btn-sm <?= $bank_only ? 'btn-danger' : 'btn-outline-danger' ?>">
      <i class="ti ti-droplet"></i> Has Blood Bank
    </a>
  </div>

  <!-- Filters -->
  <div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
      <form method="GET" action="hospitals.php" class="row g-2 align-items-end">
        <?php if ($bank_only): ?>
          <input type="hidden" name="bank" value="1">
        <?php endif; ?>

        <div class="col-md-5 col-7">
          <label class="form-label small fw-semibold mb-1">Filter by Area</label>
          <select name="area" class="form-select form-select-sm">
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

        <div class="col-md-2 col-3">
          <button type="submit" class="btn btn-danger btn-sm w-100">Filter</button>
        </div>
        <div class="col-md-2 col-2">
          <a href="hospitals.php" class="btn btn-outline-secondary btn-sm w-100">Clear</a>
        </div>
      </form>
    </div>
  </div>

  <p class="text-muted small mb-3">
    Showing <strong><?= $count ?></strong> facilit<?= $count !== 1 ? 'ies' : 'y' ?>
    <?= $bank_only ? "· <span class='text-danger fw-semibold'>Blood banks only</span>" : '' ?>
  </p>

  <!-- Hospital list -->
  <?php if ($count === 0): ?>
    <div class="text-center py-5 text-muted">
      <div class="fs-1 mb-3">🏥</div>
      <p>No hospitals match your filters.</p>
      <a href="hospitals.php" class="btn btn-outline-danger btn-sm">Clear filters</a>
    </div>
  <?php else: ?>
    <div class="d-flex flex-column gap-3" id="hosp-list">
      <?php while ($h = mysqli_fetch_assoc($result)):
          $has_bank = (bool) $h['has_blood_bank'];
      ?>
        <div class="card border-0 shadow-sm rounded-3 reveal-left">
          <div class="card-body d-flex align-items-center gap-3 py-3">
            <div class="rounded-3 bg-danger bg-opacity-10 d-flex align-items-center
                        justify-content-center flex-shrink-0"
                 style="width:50px;height:50px;font-size:1.5rem">
              <i class="ti ti-building-hospital text-danger fs-4" aria-hidden="true"></i>
            </div>

            <div class="flex-grow-1">
              <h6 class="fw-semibold mb-1"><?= htmlspecialchars($h['name']) ?></h6>
              <div class="text-muted small">
                📍 <?= htmlspecialchars($h['address']) ?>
                &nbsp;·&nbsp;
                🗺 <?= htmlspecialchars($h['area']) ?>
              </div>
            </div>

            <div class="d-flex flex-column align-items-end gap-2 flex-shrink-0">
              <span class="badge <?= $has_bank ? 'bg-success' : 'bg-secondary' ?>">
                <?= $has_bank ? '✅ Has Blood Bank' : 'No Blood Bank' ?>
              </span>
              <?php if ($h['phone']): ?>
                <a href="tel:<?= htmlspecialchars($h['phone']) ?>"
                   class="btn btn-outline-danger btn-sm py-0 px-2 small">
                  📞 <?= htmlspecialchars($h['phone']) ?>
                </a>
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
