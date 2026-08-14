<?php
/* ============================================================
   FILE: register.php
   PURPOSE: Donor self-registration with server-side validation
   ============================================================ */

require_once 'includes/db.php';
$page_title = 'Register as Donor';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name         = trim($_POST['name']         ?? '');
    $phone        = trim($_POST['phone']        ?? '');
    $blood_group  = trim($_POST['blood_group']  ?? '');
    $area         = trim($_POST['area']         ?? '');
    $last_donated = trim($_POST['last_donated'] ?? '') ?: null;
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    $allowed_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

    if (empty($name))                                  $errors[] = 'Full name is required.';
    if (empty($phone))                                 $errors[] = 'Phone number is required.';
    elseif (!preg_match('/^01[3-9]\d{8}$/', $phone))  $errors[] = 'Enter a valid Bangladeshi phone number (e.g. 01XXXXXXXXX).';
    if (!in_array($blood_group, $allowed_groups))      $errors[] = 'Please select a valid blood group.';
    if (empty($area))                                  $errors[] = 'Please select your area.';

    // Check duplicate phone
    if (empty($errors)) {
        $chk = mysqli_prepare($conn, "SELECT id FROM donors WHERE phone = ?");
        mysqli_stmt_bind_param($chk, 's', $phone);
        mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);
        if (mysqli_stmt_num_rows($chk) > 0) {
            $errors[] = 'This phone number is already registered.';
        }
        mysqli_stmt_close($chk);
    }

    // Insert if valid
    if (empty($errors)) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO donors (name, blood_group, phone, area, last_donated, is_available)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, 'sssssi',
            $name, $blood_group, $phone, $area, $last_donated, $is_available
        );
        if (mysqli_stmt_execute($stmt)) {
            $success = true;
        } else {
            $errors[] = 'Registration failed. Please try again.';
        }
        mysqli_stmt_close($stmt);
    }
}

require_once 'includes/header.php';
?>

<div class="container py-5" style="max-width:620px">
  <div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4 p-md-5">

      <h2 class="fw-bold mb-1">
        <i class="ti ti-user-plus text-danger" aria-hidden="true"></i> Register as Donor
      </h2>
      <p class="text-muted mb-4">Join the BloodLink network and help save lives in the KUET community.</p>

      <?php if ($success): ?>
        <div class="alert alert-success d-flex align-items-center gap-3" id="reg-success">
          <span class="fs-3">✅</span>
          <div>
            <strong>You're registered!</strong> Thank you for joining BloodLink KUET.
            <br><a href="index.php" class="alert-link">← Back to Home</a>
          </div>
        </div>

      <?php else: ?>

        <?php if ($errors): ?>
          <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
              <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="POST" action="register.php" novalidate id="reg-form" class="row g-3">

          <div class="col-md-6">
            <label class="form-label fw-semibold small">Full Name *</label>
            <input type="text" name="name" class="form-control" id="reg-name"
                   placeholder="Md. Rahim Uddin"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold small">Phone Number *</label>
            <input type="tel" name="phone" class="form-control" id="reg-phone"
                   placeholder="01XXXXXXXXX"
                   value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold small">Blood Group *</label>
            <select name="blood_group" class="form-select" id="reg-blood" required>
              <option value="">Select blood group</option>
              <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g):
                  $sel = (($_POST['blood_group'] ?? '') === $g) ? 'selected' : '';
              ?>
                <option value="<?= $g ?>" <?= $sel ?>><?= $g ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold small">Area / Zone *</label>
            <select name="area" class="form-select" id="reg-area" required>
              <option value="">Select area</option>
              <?php
              $areas = mysqli_query($conn, "SELECT area_name FROM areas ORDER BY area_name");
              while ($row = mysqli_fetch_assoc($areas)) {
                  $a   = htmlspecialchars($row['area_name']);
                  $sel = (($_POST['area'] ?? '') === $a) ? 'selected' : '';
                  echo "<option value=\"$a\" $sel>$a</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold small">
              Last Donation Date <span class="text-muted">(optional)</span>
            </label>
            <input type="date" name="last_donated" class="form-control" id="reg-last-don"
                   value="<?= htmlspecialchars($_POST['last_donated'] ?? '') ?>"
                   max="<?= date('Y-m-d') ?>">
          </div>

          <div class="col-12">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_available"
                     id="reg-avail"
                     <?= (isset($_POST['is_available']) || !isset($_POST['name'])) ? 'checked' : '' ?>>
              <label class="form-check-label" for="reg-avail">
                I am currently available to donate
              </label>
            </div>
          </div>

          <div class="col-12 mt-2">
            <button type="submit" class="btn btn-danger w-100 py-2 fw-semibold submit-btn" id="reg-submit">
              <i class="ti ti-heart" aria-hidden="true"></i> Register as Donor
            </button>
          </div>

        </form>
      <?php endif; ?>

    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
