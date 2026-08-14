<?php
/* ============================================================
   FILE: donors.php
   PURPOSE: Public donor directory — filterable, paginated v2.0
   ============================================================ */
require_once 'includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$page_title = 'Blood Donors';

$allowed_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

$filter_bg   = trim($_GET['blood_group'] ?? '');
$filter_area = trim($_GET['area']        ?? '');
$avail_only  = isset($_GET['available']) ? 1 : 0;
$page        = max(1, (int)($_GET['page'] ?? 1));
$per_page    = 18;
$offset      = ($page - 1) * $per_page;

if ($filter_bg && !in_array($filter_bg, $allowed_groups)) $filter_bg = '';

// Count
$sql_count = "SELECT COUNT(*) FROM donors WHERE 1=1";
$params = []; $types = '';
if ($filter_bg !== '')  { $sql_count .= " AND blood_group = ?"; $params[] = $filter_bg;   $types .= 's'; }
if ($filter_area !== '') { $sql_count .= " AND area = ?";        $params[] = $filter_area;  $types .= 's'; }
if ($avail_only)         { $sql_count .= " AND is_available = 1"; }

$stmt_c = mysqli_prepare($conn, $sql_count);
if ($params) mysqli_stmt_bind_param($stmt_c, $types, ...$params);
mysqli_stmt_execute($stmt_c);
$count = mysqli_fetch_row(mysqli_stmt_get_result($stmt_c))[0];
$total_pages = max(1, ceil($count / $per_page));

// Fetch page
$sql = "SELECT * FROM donors WHERE 1=1";
if ($filter_bg !== '')  { $sql .= " AND blood_group = ?"; }
if ($filter_area !== '') { $sql .= " AND area = ?"; }
if ($avail_only)         { $sql .= " AND is_available = 1"; }
$sql .= " ORDER BY is_available DESC, created_at DESC LIMIT ? OFFSET ?";

$params2 = array_merge($params, [$per_page, $offset]);
$types2  = $types . 'ii';
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types2, ...$params2);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

require_once 'includes/header.php';
?>

<div class="container py-5">

  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
    <div>
      <h1 class="fw-bold mb-1" style="font-family:'Outfit',sans-serif;letter-spacing:-0.03em;">
        <span class="text-gradient-red">🩸 Blood Donors</span>
      </h1>
      <p style="color:var(--text-muted);" class="small mb-0">KUET community donor directory — <?= $count ?> donor<?= $count !== 1 ? 's' : '' ?> found</p>
    </div>
    <a href="register.php" class="btn btn-danger fw-semibold rounded-pill px-4">
      <i class="ti ti-user-plus"></i> Register as Donor
    </a>
  </div>

  <!-- Blood Group Quick Filters -->
  <div class="d-flex flex-wrap gap-2 mb-4 justify-content-center" id="blood-filters">
    <?php
    $allActive = ($filter_bg === '') ? 'active' : '';
    $base_url = 'donors.php' . ($filter_area ? '?area='.urlencode($filter_area) : '') . ($avail_only ? ($filter_area?'&':'?').'available=1' : '');
    echo "<a href='$base_url' class='blood-filter-btn $allActive'>All</a>";
    foreach ($allowed_groups as $g):
      $active = ($filter_bg === $g) ? 'active' : '';
      $href = 'donors.php?blood_group='.urlencode($g)
            . ($filter_area ? '&area='.urlencode($filter_area) : '')
            . ($avail_only ? '&available=1' : '');
    ?>
      <a href="<?= $href ?>" class="blood-filter-btn <?= $active ?>"><?= $g ?></a>
    <?php endforeach; ?>
  </div>

  <!-- Filter Card -->
  <div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
      <form method="GET" action="donors.php" class="row g-2 align-items-end" id="donor-filter-form">
        <?php if ($filter_bg): ?>
          <input type="hidden" name="blood_group" value="<?= htmlspecialchars($filter_bg) ?>">
        <?php endif; ?>

        <div class="col-md-4 col-6">
          <label class="form-label">Area</label>
          <select name="area" class="form-select form-select-sm" id="filter-area">
            <option value="">All Areas</option>
            <?php
            $areas = mysqli_query($conn, "SELECT area_name FROM areas ORDER BY area_name");
            while ($row = mysqli_fetch_assoc($areas)) {
              $a = htmlspecialchars($row['area_name']);
              $sel = ($filter_area === $row['area_name']) ? 'selected' : '';
              echo "<option value=\"$a\" $sel>$a</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-3 col-6 d-flex align-items-end">
          <div class="form-check mb-1">
            <input class="form-check-input" type="checkbox" name="available" id="avail_chk"
                   <?= $avail_only ? 'checked' : '' ?>>
            <label class="form-check-label small fw-semibold" for="avail_chk">Available only</label>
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

  <!-- Donor Grid -->
  <?php if ($count === 0): ?>
    <div class="empty-state">
      <div class="empty-icon">🔍</div>
      <h5 class="fw-bold">No donors match your filters</h5>
      <p class="text-muted small">Try removing some filters or check back later.</p>
      <a href="donors.php" class="btn btn-outline-danger btn-sm mt-2 rounded-pill">Clear All Filters</a>
    </div>
  <?php else: ?>
    <div class="row g-3" id="all-donors">
      <?php while ($d = mysqli_fetch_assoc($result)):
        $available = (bool)$d['is_available'];
        $words     = explode(' ', $d['name']);
        $initials  = strtoupper(substr($words[0],0,1) . (isset($words[1]) ? substr($words[1],0,1) : ''));
        $donorData = htmlspecialchars(json_encode([
          'name'        => $d['name'],
          'blood_group' => $d['blood_group'],
          'area'        => $d['area'],
          'phone'       => $d['phone'],
          'last_donated'=> $d['last_donated'],
          'is_available'=> $available,
          'initials'    => $initials,
        ]));
      ?>
        <div class="col-lg-4 col-md-6 reveal">
          <div class="card h-100 donor-card border-0 shadow-sm <?= $available ? '' : 'opacity-65' ?>"
               data-donor='<?= $donorData ?>'>
            <div class="card-body pb-2">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="donor-avatar"><?= $initials ?></div>
                <div class="flex-grow-1 overflow-hidden">
                  <h6 class="mb-0 fw-semibold text-truncate"><?= htmlspecialchars($d['name']) ?></h6>
                  <small style="color:var(--text-muted);">📍 <?= htmlspecialchars($d['area']) ?></small>
                </div>
                <span class="blood-badge"><?= htmlspecialchars($d['blood_group']) ?></span>
              </div>

              <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge <?= $available ? 'bg-success' : 'bg-secondary' ?>">
                  <?= $available ? '✓ Available' : '✗ Unavailable' ?>
                </span>
                <?php if ($d['last_donated']): ?>
                  <small style="color:var(--text-muted);">🗓 <?= date('d M Y', strtotime($d['last_donated'])) ?></small>
                <?php endif; ?>
              </div>
            </div>

            <?php if ($available): ?>
              <div class="card-footer bg-transparent pt-2 pb-3 px-3 d-flex gap-2">
                <a href="tel:<?= htmlspecialchars($d['phone']) ?>" class="btn-call flex-grow-1 text-center text-decoration-none">
                  <i class="ti ti-phone"></i> <?= htmlspecialchars($d['phone']) ?>
                </a>
                <a href="#" class="btn-whatsapp flex-shrink-0"
                   data-phone="<?= htmlspecialchars($d['phone']) ?>"
                   data-msg="Hi <?= htmlspecialchars(addslashes($d['name'])) ?>, I found your contact on BloodLink KUET. I urgently need <?= $d['blood_group'] ?> blood. Can you help?"
                   target="_blank" rel="noopener" title="Contact via WhatsApp">
                   <svg width="13" height="13" viewBox="0 0 24 24" fill="white"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                   WA
                </a>
              </div>
            <?php else: ?>
              <div class="card-footer bg-transparent pt-2 pb-3 px-3">
                <span class="text-muted small">Not available for donation right now</span>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endwhile; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
      <nav class="mt-5" aria-label="Donor pages">
        <ul class="pagination justify-content-center gap-1">
          <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link rounded-3" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
              ‹ Prev
            </a>
          </li>
          <?php for ($p = 1; $p <= $total_pages; $p++): ?>
            <li class="page-item <?= $p === $page ? 'active' : '' ?>">
              <a class="page-link rounded-3" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
            </li>
          <?php endfor; ?>
          <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
            <a class="page-link rounded-3" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
              Next ›
            </a>
          </li>
        </ul>
      </nav>
    <?php endif; ?>

  <?php endif; ?>

</div>

<?php
mysqli_stmt_close($stmt);
require_once 'includes/footer.php';
?>
