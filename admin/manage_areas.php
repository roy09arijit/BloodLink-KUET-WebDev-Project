<?php
/* ============================================================
   FILE: admin/manage_areas.php
   PURPOSE: Admin CRUD for KUET area zones
   ============================================================ */

session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once '../includes/db.php';

$errors = [];

// ── DELETE ──────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    // Check if any donors/hospitals use this area
    $chk = mysqli_prepare($conn, "SELECT COUNT(*) FROM donors WHERE area = (SELECT area_name FROM areas WHERE id=?)");
    mysqli_stmt_bind_param($chk, 'i', $id);
    mysqli_stmt_execute($chk);
    $used_by_donors = mysqli_fetch_row(mysqli_stmt_get_result($chk))[0];

    if ($used_by_donors > 0) {
        header('Location: manage_areas.php?msg=in_use');
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM areas WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header('Location: manage_areas.php?msg=deleted');
    }
    exit;
}

// ── ADD / EDIT SUBMIT ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = (int) ($_POST['id'] ?? 0);
    $area_name = trim($_POST['area_name'] ?? '');

    if (empty($area_name)) {
        $errors[] = 'Area name is required.';
    } else {
        // Check duplicate
        $chk_sql = $id > 0
            ? "SELECT id FROM areas WHERE area_name = ? AND id != ?"
            : "SELECT id FROM areas WHERE area_name = ?";
        $chk = mysqli_prepare($conn, $chk_sql);
        if ($id > 0) {
            mysqli_stmt_bind_param($chk, 'si', $area_name, $id);
        } else {
            mysqli_stmt_bind_param($chk, 's', $area_name);
        }
        mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);
        if (mysqli_stmt_num_rows($chk) > 0) {
            $errors[] = 'Area name already exists.';
        }
        mysqli_stmt_close($chk);
    }

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = mysqli_prepare($conn, "UPDATE areas SET area_name = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'si', $area_name, $id);
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO areas (area_name) VALUES (?)");
            mysqli_stmt_bind_param($stmt, 's', $area_name);
        }
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header('Location: manage_areas.php?msg=' . ($id > 0 ? 'updated' : 'added'));
        exit;
    }
}

// ── LOAD FOR EDIT ────────────────────────────────────────────
$edit = null;
if (isset($_GET['edit'])) {
    $id   = (int) $_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM areas WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// ── LIST with donor/hospital counts ──────────────────────────
$areas = mysqli_query($conn,
    "SELECT a.*,
            (SELECT COUNT(*) FROM donors   WHERE area = a.area_name) AS donor_count,
            (SELECT COUNT(*) FROM hospitals WHERE area = a.area_name) AS hosp_count
     FROM areas a ORDER BY a.area_name"
);
$total = mysqli_num_rows($areas);

$flash_map = [
    'added'   => ['success', '✅ Area added.'],
    'updated' => ['success', '✅ Area updated.'],
    'deleted' => ['warning', '🗑️ Area deleted.'],
    'in_use'  => ['danger',  '⚠️ Cannot delete: area has registered donors.'],
];
$flash = $flash_map[$_GET['msg'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Areas — BloodLink Admin</title>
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
    <a href="manage_donors.php"    class="btn btn-outline-light btn-sm">Donors</a>
    <a href="manage_hospitals.php" class="btn btn-outline-light btn-sm">Hospitals</a>
    <a href="manage_areas.php"     class="btn btn-outline-light btn-sm active">Areas</a>
    <a href="../logout.php"        class="btn btn-light text-danger btn-sm fw-semibold">Logout</a>
  </div>
</nav>

<div class="container-fluid py-4 px-4">

  <?php if ($flash): ?>
    <div class="alert alert-<?= $flash[0] ?> alert-dismissible">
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
            <?= $edit ? '✏️ Edit Area' : '➕ Add Area' ?>
          </h5>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger py-2 small">
              <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
            </div>
          <?php endif; ?>

          <form method="POST" action="manage_areas.php">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">

            <div class="mb-3">
              <label class="form-label small fw-semibold">Area Name *</label>
              <input type="text" name="area_name" class="form-control form-control-sm"
                     placeholder="e.g. KUET Campus"
                     value="<?= htmlspecialchars($edit['area_name'] ?? $_POST['area_name'] ?? '') ?>" required>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-danger btn-sm flex-grow-1">
                <?= $edit ? 'Update Area' : 'Add Area' ?>
              </button>
              <?php if ($edit): ?>
                <a href="manage_areas.php" class="btn btn-outline-secondary btn-sm">Cancel</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- AREAS TABLE -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-3">
            All Areas <span class="badge bg-secondary"><?= $total ?></span>
          </h5>

          <?php if ($total === 0): ?>
            <p class="text-muted text-center py-4">No areas added yet.</p>
          <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle table-sm mb-0">
              <thead class="table-light">
                <tr><th>#</th><th>Area Name</th><th>Donors</th><th>Hospitals</th><th>Actions</th></tr>
              </thead>
              <tbody>
                <?php $i = 1; while ($a = mysqli_fetch_assoc($areas)): ?>
                <tr>
                  <td class="text-muted small"><?= $i++ ?></td>
                  <td class="fw-semibold"><?= htmlspecialchars($a['area_name']) ?></td>
                  <td>
                    <span class="badge bg-danger bg-opacity-10 text-danger">
                      <?= $a['donor_count'] ?> donors
                    </span>
                  </td>
                  <td>
                    <span class="badge bg-primary bg-opacity-10 text-primary">
                      <?= $a['hosp_count'] ?> hospitals
                    </span>
                  </td>
                  <td>
                    <div class="d-flex gap-1">
                      <a href="manage_areas.php?edit=<?= $a['id'] ?>"
                         class="btn btn-outline-primary btn-sm px-2 py-0" title="Edit">
                        <i class="ti ti-edit" aria-hidden="true"></i>
                      </a>
                      <?php if ($a['donor_count'] == 0 && $a['hosp_count'] == 0): ?>
                        <a href="manage_areas.php?delete=<?= $a['id'] ?>"
                           class="btn btn-outline-danger btn-sm px-2 py-0" title="Delete"
                           onclick="return confirm('Delete area: <?= htmlspecialchars(addslashes($a['area_name'])) ?>?')">
                          <i class="ti ti-trash" aria-hidden="true"></i>
                        </a>
                      <?php else: ?>
                        <button class="btn btn-outline-secondary btn-sm px-2 py-0" disabled title="In use">
                          <i class="ti ti-lock" aria-hidden="true"></i>
                        </button>
                      <?php endif; ?>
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

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
