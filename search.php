<?php
/* ============================================================
   FILE: search.php
   PURPOSE: Blood donor search — GET params: ?blood_group=A+&area=Boyra
   VERSION: 2.0
   ============================================================ */

require_once 'includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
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
  <div class="card shadow-sm border-0 rounded-3 mb-5" style="background:var(--bg-section);">
    <div class="card-body p-4 p-md-5">
      <h2 class="fw-bold mb-4 text-center" style="font-family:'Outfit',sans-serif;letter-spacing:-0.03em;">
        🔍 Find a <span class="text-gradient-red">Blood Donor</span>
      </h2>
      <form action="search.php" method="GET" class="row g-3 justify-content-center" id="search-form">
        <div class="col-md-4">
          <label class="form-label">Blood Group</label>
          <select name="blood_group" class="form-select form-select-lg" id="search-blood-group" style="border-color:var(--border);">
            <option value="">Any Blood Group</option>
            <?php foreach ($allowed_groups as $g): ?>
              <option value="<?= $g ?>" <?= ($g === $blood_group) ? 'selected' : '' ?>><?= $g ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Location / Area</label>
          <select name="area" class="form-select form-select-lg" id="search-area" style="border-color:var(--border);">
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

        <div class="col-md-3 d-flex flex-column justify-content-end">
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-danger btn-lg flex-grow-1 fw-bold">
               Search
            </button>
            <?php if ($blood_group || $area): ?>
              <a href="search.php" class="btn btn-outline-secondary btn-lg d-flex align-items-center px-3" title="Clear Filters">
                <i class="ti ti-x"></i>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Results header -->
  <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom flex-wrap gap-3">
    <h2 class="h4 fw-bold mb-0" style="font-family:'Outfit',sans-serif;">
      <?php if ($blood_group || $area): ?>
        Results for
        <?= $blood_group ? "<span class='blood-badge mx-1'>$blood_group</span>" : '' ?>
        <?= $area ? " in <strong class='text-danger'>".htmlspecialchars($area)."</strong>" : '' ?>
      <?php else: ?>
        All Available Donors
      <?php endif; ?>
    </h2>
    <span class="badge" style="background:var(--crimson-soft);color:var(--crimson);font-size:.9rem;padding:.5rem 1rem;">
      <?= $count ?> donor<?= $count !== 1 ? 's' : '' ?> found
    </span>
  </div>

  <!-- Results grid -->
  <?php if ($count === 0): ?>
    <div class="empty-state py-5">
      <div class="empty-icon" style="font-size:4rem;margin-bottom:1.5rem;">🚨</div>
      <h4 class="fw-bold mb-3" style="font-family:'Outfit',sans-serif;">No Donors Found</h4>
      <p class="text-muted mb-4" style="max-width:500px;margin:0 auto;">
        We couldn't find any available donors matching your current search criteria.
        Try broadening your search or submit an urgent blood request.
      </p>
      <div class="d-flex justify-content-center gap-3">
        <a href="search.php" class="btn btn-outline-danger rounded-pill px-4">Clear Filters</a>
        <button class="btn-urgency" data-bs-toggle="modal" data-bs-target="#urgencyModal">
          🆘 Request Blood Urgently
        </button>
      </div>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php while ($d = mysqli_fetch_assoc($result)):
          $words    = explode(' ', $d['name']);
          $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
          $donorData = htmlspecialchars(json_encode([
            'name'        => $d['name'],
            'blood_group' => $d['blood_group'],
            'area'        => $d['area'],
            'phone'       => $d['phone'],
            'last_donated'=> $d['last_donated'],
            'is_available'=> true,
            'initials'    => $initials,
          ]));
      ?>
        <div class="col-lg-4 col-md-6 reveal">
          <div class="card donor-card h-100 shadow-sm border-0" data-donor='<?= $donorData ?>'>
            <div class="card-body pb-2">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="donor-avatar" style="width:56px;height:56px;font-size:1.2rem;"><?= $initials ?></div>
                <div class="flex-grow-1">
                  <h6 class="mb-0 fw-bold fs-5"><?= htmlspecialchars($d['name']) ?></h6>
                  <small style="color:var(--text-muted);font-weight:500;">📍 <?= htmlspecialchars($d['area']) ?></small>
                </div>
                <span class="blood-badge fs-6 px-3 py-2 shadow-sm">
                  <?= htmlspecialchars($d['blood_group']) ?>
                </span>
              </div>
              <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                 <span class="badge bg-success">✓ Available Now</span>
                <?php if ($d['last_donated']): ?>
                  <small style="color:var(--text-muted);">🗓 Last donated: <?= date('M d, Y', strtotime($d['last_donated'])) ?></small>
                <?php endif; ?>
              </div>
            </div>
            <div class="card-footer bg-transparent pt-3 pb-3 px-3 d-flex gap-2 border-top-0">
               <a href="tel:<?= htmlspecialchars($d['phone']) ?>" class="btn-call flex-grow-1 text-center py-2 fs-6">
                 <i class="ti ti-phone"></i> Call Donor
               </a>
               <a href="#" class="btn-whatsapp py-2 px-3"
                  data-phone="<?= htmlspecialchars($d['phone']) ?>"
                  data-msg="Hi <?= htmlspecialchars(addslashes($d['name'])) ?>, I found your contact on BloodLink KUET. I urgently need <?= $d['blood_group'] ?> blood. Can you help?"
                  target="_blank" rel="noopener" title="Contact via WhatsApp">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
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
