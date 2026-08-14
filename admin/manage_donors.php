<?php
/* ============================================================
   FILE: admin/manage_donors.php
   PURPOSE: Full CRUD — Add, Edit, Delete donors
   ============================================================ */

session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once '../includes/db.php';

$allowed_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
$errors = [];

// ── DELETE ──────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id   = (int) $_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM donors WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: manage_donors.php?msg=deleted');
    exit;
}

// ── ADD / EDIT SUBMIT ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = (int) ($_POST['id'] ?? 0);
    $name         = trim($_POST['name']         ?? '');
    $phone        = trim($_POST['phone']        ?? '');
    $blood_group  = trim($_POST['blood_group']  ?? '');
    $area         = trim($_POST['area']         ?? '');
    $last_donated = trim($_POST['last_donated'] ?? '') ?: null;
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    if (empty($name))                              $errors[] = 'Name required.';
    if (!preg_match('/^01[3-9]\d{8}$/', $phone))  $errors[] = 'Invalid phone (e.g. 01XXXXXXXXX).';
    if (!in_array($blood_group, $allowed_groups))  $errors[] = 'Invalid blood group.';
    if (empty($area))                              $errors[] = 'Area required.';

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = mysqli_prepare($conn,
                "UPDATE donors SET name=?, blood_group=?, phone=?, area=?, last_donated=?, is_available=? WHERE id=?"
            );
            mysqli_stmt_bind_param($stmt, 'sssssii',
                $name, $blood_group, $phone, $area, $last_donated, $is_available, $id
            );
        } else {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO donors (name, blood_group, phone, area, last_donated, is_available) VALUES (?,?,?,?,?,?)"
            );
            mysqli_stmt_bind_param($stmt, 'sssssi',
                $name, $blood_group, $phone, $area, $last_donated, $is_available
            );
        }
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header('Location: manage_donors.php?msg=' . ($id > 0 ? 'updated' : 'added'));
        exit;
    }
}

// ── LOAD FOR EDIT ────────────────────────────────────────────
$edit_donor = null;
if (isset($_GET['edit'])) {
    $id   = (int) $_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM donors WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $edit_donor = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// ── SEARCH / FILTER ─────────────────────────────────────────
$search    = trim($_GET['search'] ?? '');
$filter_bg = $_GET['bg'] ?? '';
if ($filter_bg && !in_array($filter_bg, $allowed_groups)) $filter_bg = '';

$sql = "SELECT * FROM donors WHERE 1=1";
$params = []; $types = '';

if ($search !== '') {
    $sql .= " AND (name LIKE ? OR phone LIKE ?)";
    $like = "%$search%";
    $params[] = $like; $params[] = $like;
    $types .= 'ss';
}
if ($filter_bg !== '') {
    $sql .= " AND blood_group = ?";
    $params[] = $filter_bg;
    $types .= 's';
}
$sql .= " ORDER BY created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($params) mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$donors = mysqli_stmt_get_result($stmt);
$total  = mysqli_num_rows($donors);

// Flash messages
$flash_map = [
    'added'   => ['success', '✅ Donor added successfully.'],
    'updated' => ['success', '✅ Donor updated successfully.'],
    'deleted' => ['warning', '🗑️ Donor deleted.'],
];
$flash = $flash_map[$_GET['msg'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Donors — BloodLink Admin</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>body { background: #f8f9fa; }</style>
</head>
<body>

<nav class="navbar navbar-dark bg-danger px-4 shadow-sm sticky-top">
  <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="dashboard.php">
    <div class="bg-white p-1 rounded-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; box-shadow: 0 2px 4px rgba(0,0,0,0.08);">
      <img src="../assets/images/logo.png" alt="KUET Logo" class="img-fluid" style="max-height: 100%; object-fit: contain;">
    </div>
    <span>BloodLink <span class="text-white-50">Admin</span></span>
  </a>
  <div class="d-flex gap-2">
    <a href="dashboard.php"        class="btn btn-outline-light btn-sm">Dashboard</a>
    <a href="manage_donors.php"    class="btn btn-outline-light btn-sm active">Donors</a>
    <a href="manage_hospitals.php" class="btn btn-outline-light btn-sm">Hospitals</a>
    <a href="manage_areas.php"     class="btn btn-outline-light btn-sm">Areas</a>
    <a href="../logout.php"        class="btn btn-light text-danger btn-sm fw-semibold">Logout</a>
  </div>
</nav>

<div class="container-fluid py-4 px-4">

  <?php if ($flash): ?>
    <div class="alert alert-<?= $flash[0] ?> alert-dismissible" role="alert">
      <?= $flash[1] ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="row g-4">

    <!-- ADD / EDIT FORM -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-3">
            <?= $edit_donor ? '✏️ Edit Donor' : '➕ Add New Donor' ?>
          </h5>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger py-2 small">
              <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
            </div>
          <?php endif; ?>

          <form method="POST" action="manage_donors.php">
            <input type="hidden" name="id" value="<?= $edit_donor['id'] ?? 0 ?>">

            <div class="mb-3">
              <label class="form-label small fw-semibold">Full Name *</label>
              <input type="text" name="name" class="form-control form-control-sm"
                     value="<?= htmlspecialchars($edit_donor['name'] ?? $_POST['name'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Phone *</label>
              <input type="tel" name="phone" class="form-control form-control-sm"
                     placeholder="01XXXXXXXXX"
                     value="<?= htmlspecialchars($edit_donor['phone'] ?? $_POST['phone'] ?? '') ?>" required>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-6">
                <label class="form-label small fw-semibold">Blood Group *</label>
                <select name="blood_group" class="form-select form-select-sm" required>
                  <?php foreach ($allowed_groups as $g): ?>
                    <option value="<?= $g ?>" <?= (($edit_donor['blood_group'] ?? '') === $g) ? 'selected' : '' ?>>
                      <?= $g ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-6">
                <label class="form-label small fw-semibold">Area *</label>
                <select name="area" class="form-select form-select-sm" required>
                  <option value="">Select...</option>
                  <?php
                  $areas = mysqli_query($conn, "SELECT area_name FROM areas ORDER BY area_name");
                  while ($row = mysqli_fetch_assoc($areas)) {
                      $a = htmlspecialchars($row['area_name']);
                      $s = (($edit_donor['area'] ?? '') === $a) ? 'selected' : '';
                      echo "<option value=\"$a\" $s>$a</option>";
                  }
                  ?>
                </select>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Last Donated</label>
              <input type="date" name="last_donated" class="form-control form-control-sm"
                     value="<?= htmlspecialchars($edit_donor['last_donated'] ?? '') ?>">
            </div>

            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" name="is_available" id="avail"
                     <?= ($edit_donor['is_available'] ?? 1) ? 'checked' : '' ?>>
              <label class="form-check-label small" for="avail">Currently available</label>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-danger btn-sm flex-grow-1">
                <?= $edit_donor ? 'Update Donor' : 'Add Donor' ?>
              </button>
              <?php if ($edit_donor): ?>
                <a href="manage_donors.php" class="btn btn-outline-secondary btn-sm">Cancel</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- DONOR TABLE -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">All Donors <span class="badge bg-secondary"><?= $total ?></span></h5>
          </div>

          <!-- Search + filter -->
          <form method="GET" action="manage_donors.php" class="row g-2 mb-3" id="donor-search-form">
            <div class="col-7">
              <input type="text" name="search" class="form-control form-control-sm"
                     placeholder="🔍 Search name or phone..."
                     value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-3">
              <select name="bg" class="form-select form-select-sm">
                <option value="">All Groups</option>
                <?php foreach ($allowed_groups as $g): ?>
                  <option value="<?= $g ?>" <?= ($filter_bg === $g) ? 'selected' : '' ?>><?= $g ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-2">
              <button type="submit" class="btn btn-danger btn-sm w-100">Filter</button>
            </div>
          </form>

          <?php if ($total === 0): ?>
            <p class="text-muted text-center py-4">No donors found.</p>
          <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle table-sm mb-0">
              <thead class="table-light">
                <tr>
                  <th>#</th><th>Name</th><th>Blood</th><th>Area</th>
                  <th>Phone</th><th>Status</th><th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = 1; while ($d = mysqli_fetch_assoc($donors)): ?>
                <tr>
                  <td class="text-muted small"><?= $i++ ?></td>
                  <td class="fw-semibold"><?= htmlspecialchars($d['name']) ?></td>
                  <td><span class="badge bg-danger"><?= $d['blood_group'] ?></span></td>
                  <td class="small"><?= htmlspecialchars($d['area']) ?></td>
                  <td class="small"><?= htmlspecialchars($d['phone']) ?></td>
                  <td>
                    <span class="badge <?= $d['is_available'] ? 'bg-success' : 'bg-secondary' ?>">
                      <?= $d['is_available'] ? 'Available' : 'Unavailable' ?>
                    </span>
                  </td>
                  <td>
                    <div class="d-flex gap-1">
                      <a href="manage_donors.php?edit=<?= $d['id'] ?>"
                         class="btn btn-outline-primary btn-sm px-2 py-0" title="Edit">
                        <i class="ti ti-edit" aria-hidden="true"></i>
                      </a>
                      <a href="manage_donors.php?delete=<?= $d['id'] ?>"
                         class="btn btn-outline-danger btn-sm px-2 py-0" title="Delete"
                         onclick="return confirm('Delete <?= htmlspecialchars(addslashes($d['name'])) ?>?')">
                        <i class="ti ti-trash" aria-hidden="true"></i>
                      </a>
                    </div>
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
          <?php endif; ?>

        </div>
      </div>
    </div>

  </div><!-- /row -->
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
