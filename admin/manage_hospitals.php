<?php
/* ============================================================
   FILE: admin/manage_hospitals.php
   PURPOSE: Admin CRUD for hospitals & blood banks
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
    $id   = (int) $_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM hospitals WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: manage_hospitals.php?msg=deleted');
    exit;
}

// ── ADD / EDIT SUBMIT ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id             = (int) ($_POST['id'] ?? 0);
    $name           = trim($_POST['name']    ?? '');
    $address        = trim($_POST['address'] ?? '');
    $area           = trim($_POST['area']    ?? '');
    $phone          = trim($_POST['phone']   ?? '');
    $has_blood_bank = isset($_POST['has_blood_bank']) ? 1 : 0;

    if (empty($name)) $errors[] = 'Hospital name is required.';
    if (empty($area)) $errors[] = 'Area is required.';
    if ($phone && !preg_match('/^0\d{9,10}$/', $phone)) $errors[] = 'Invalid phone number.';

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = mysqli_prepare($conn,
                "UPDATE hospitals SET name=?, address=?, area=?, phone=?, has_blood_bank=? WHERE id=?"
            );
            mysqli_stmt_bind_param($stmt, 'ssssii', $name, $address, $area, $phone, $has_blood_bank, $id);
        } else {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO hospitals (name, address, area, phone, has_blood_bank) VALUES (?,?,?,?,?)"
            );
            mysqli_stmt_bind_param($stmt, 'ssssi', $name, $address, $area, $phone, $has_blood_bank);
        }
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header('Location: manage_hospitals.php?msg=' . ($id > 0 ? 'updated' : 'added'));
        exit;
    }
}

// ── LOAD FOR EDIT ────────────────────────────────────────────
$edit = null;
if (isset($_GET['edit'])) {
    $id   = (int) $_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM hospitals WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// ── LIST ALL ─────────────────────────────────────────────────
$hospitals = mysqli_query($conn, "SELECT * FROM hospitals ORDER BY has_blood_bank DESC, name ASC");
$total     = mysqli_num_rows($hospitals);

$flash_map = [
    'added'   => ['success', '✅ Hospital added.'],
    'updated' => ['success', '✅ Hospital updated.'],
    'deleted' => ['warning', '🗑️ Hospital deleted.'],
];
$flash = $flash_map[$_GET['msg'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Hospitals — BloodLink Admin</title>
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
    <a href="manage_hospitals.php" class="btn btn-outline-light btn-sm active">Hospitals</a>
    <a href="manage_areas.php"     class="btn btn-outline-light btn-sm">Areas</a>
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
            <?= $edit ? '✏️ Edit Hospital' : '➕ Add Hospital' ?>
          </h5>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger py-2 small">
              <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
            </div>
          <?php endif; ?>

          <form method="POST" action="manage_hospitals.php">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">

            <div class="mb-3">
              <label class="form-label small fw-semibold">Hospital Name *</label>
              <input type="text" name="name" class="form-control form-control-sm"
                     placeholder="e.g. Khulna Medical College"
                     value="<?= htmlspecialchars($edit['name'] ?? $_POST['name'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Address</label>
              <input type="text" name="address" class="form-control form-control-sm"
                     placeholder="Street / locality"
                     value="<?= htmlspecialchars($edit['address'] ?? $_POST['address'] ?? '') ?>">
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Area *</label>
              <select name="area" class="form-select form-select-sm" required>
                <option value="">Select area</option>
                <?php
                $areas = mysqli_query($conn, "SELECT area_name FROM areas ORDER BY area_name");
                while ($row = mysqli_fetch_assoc($areas)) {
                    $a   = htmlspecialchars($row['area_name']);
                    $sel = (($edit['area'] ?? '') === $a) ? 'selected' : '';
                    echo "<option value=\"$a\" $sel>$a</option>";
                }
                ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Phone</label>
              <input type="tel" name="phone" class="form-control form-control-sm"
                     placeholder="041-XXXXXX"
                     value="<?= htmlspecialchars($edit['phone'] ?? $_POST['phone'] ?? '') ?>">
            </div>

            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" name="has_blood_bank"
                     id="bank_chk" <?= ($edit['has_blood_bank'] ?? 0) ? 'checked' : '' ?>>
              <label class="form-check-label small" for="bank_chk">Has Blood Bank</label>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-danger btn-sm flex-grow-1">
                <?= $edit ? 'Update Hospital' : 'Add Hospital' ?>
              </button>
              <?php if ($edit): ?>
                <a href="manage_hospitals.php" class="btn btn-outline-secondary btn-sm">Cancel</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- HOSPITAL TABLE -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
          <h5 class="fw-bold mb-3">
            All Hospitals <span class="badge bg-secondary"><?= $total ?></span>
          </h5>

          <?php if ($total === 0): ?>
            <p class="text-muted text-center py-4">No hospitals added yet.</p>
          <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle table-sm mb-0">
              <thead class="table-light">
                <tr>
                  <th>#</th><th>Name</th><th>Area</th><th>Phone</th><th>Blood Bank</th><th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = 1; while ($h = mysqli_fetch_assoc($hospitals)): ?>
                <tr>
                  <td class="text-muted small"><?= $i++ ?></td>
                  <td>
                    <div class="fw-semibold"><?= htmlspecialchars($h['name']) ?></div>
                    <?php if ($h['address']): ?>
                      <div class="text-muted small"><?= htmlspecialchars($h['address']) ?></div>
                    <?php endif; ?>
                  </td>
                  <td class="small"><?= htmlspecialchars($h['area']) ?></td>
                  <td class="small"><?= $h['phone'] ? htmlspecialchars($h['phone']) : '—' ?></td>
                  <td>
                    <span class="badge <?= $h['has_blood_bank'] ? 'bg-success' : 'bg-secondary' ?>">
                      <?= $h['has_blood_bank'] ? '✅ Yes' : 'No' ?>
                    </span>
                  </td>
                  <td>
                    <div class="d-flex gap-1">
                      <a href="manage_hospitals.php?edit=<?= $h['id'] ?>"
                         class="btn btn-outline-primary btn-sm px-2 py-0" title="Edit">
                        <i class="ti ti-edit" aria-hidden="true"></i>
                      </a>
                      <a href="manage_hospitals.php?delete=<?= $h['id'] ?>"
                         class="btn btn-outline-danger btn-sm px-2 py-0" title="Delete"
                         onclick="return confirm('Delete <?= htmlspecialchars(addslashes($h['name'])) ?>?')">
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

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
