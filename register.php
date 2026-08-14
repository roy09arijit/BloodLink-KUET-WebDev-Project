<?php
/* ============================================================
   FILE: register.php
   PURPOSE: Public donor registration (v2.0)
            - Includes Rate Limiting
            - CSRF Protection
            - Multi-step form UI
   ============================================================ */
require_once 'includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$page_title = 'Register as Donor';

$success = false;
$error   = '';

// Simple Rate Limiting (1 registration per IP per 5 mins)
$ip = $_SERVER['REMOTE_ADDR'];
$rate_limit_key = 'last_reg_' . md5($ip);
$rate_limit_time = 5 * 60; // 5 mins

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
        $error = "Session expired or invalid form submission. Please refresh and try again.";
    } 
    // Rate limit check
    elseif (isset($_SESSION[$rate_limit_key]) && (time() - $_SESSION[$rate_limit_key] < $rate_limit_time)) {
        $error = "You are registering too quickly. Please wait a few minutes before trying again.";
    }
    else {
        $name   = trim($_POST['name'] ?? '');
        $bg     = trim($_POST['blood_group'] ?? '');
        $phone  = trim($_POST['phone'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $area   = trim($_POST['area'] ?? '');
        $notes  = trim($_POST['notes'] ?? '');
        $avail  = isset($_POST['is_available']) ? 1 : 0;
        $last_d = !empty($_POST['last_donated']) ? $_POST['last_donated'] : null;

        $allowed_bg = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

        // Validation
        if (!$name || !$bg || !$phone || !$area) {
            $error = "Please fill all required fields.";
        } elseif (!in_array($bg, $allowed_bg)) {
            $error = "Invalid blood group selected.";
        } elseif (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
            $error = "Invalid phone number. Must be 11 digits starting with 01.";
        } else {
            // Check for duplicate phone
            $stmt_chk = mysqli_prepare($conn, "SELECT id FROM donors WHERE phone = ?");
            mysqli_stmt_bind_param($stmt_chk, "s", $phone);
            mysqli_stmt_execute($stmt_chk);
            if (mysqli_num_rows(mysqli_stmt_get_result($stmt_chk)) > 0) {
                $error = "This phone number is already registered.";
            } else {
                // Insert
                $stmt = mysqli_prepare($conn, "INSERT INTO donors (name, blood_group, phone, email, area, last_donated, is_available, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssssssis", $name, $bg, $phone, $email, $area, $last_d, $avail, $notes);
                
                if (mysqli_stmt_execute($stmt)) {
                    $success = true;
                    $_SESSION[$rate_limit_key] = time(); // Update rate limit
                } else {
                    $error = "Database error. Please try again later.";
                }
                mysqli_stmt_close($stmt);
            }
            mysqli_stmt_close($stmt_chk);
        }
    }
}

// Generate CSRF token if missing
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once 'includes/header.php';
?>

<div class="container py-5" style="max-width:800px;">

  <?php if ($success): ?>
    <div class="card reg-success-card shadow-lg border-0 rounded-4">
      <div class="card-body py-5">
        <div class="mb-4" style="font-size:4.5rem;">🎉</div>
        <h2 class="fw-bold mb-3" style="font-family:'Outfit',sans-serif;">Thank You, Hero!</h2>
        <p class="lead text-muted mb-4 px-md-5">
          Your registration as a donor is successful. Your contact is now securely listed on BloodLink KUET, ready to save lives.
        </p>
        <div class="d-flex justify-content-center gap-3">
          <a href="donors.php" class="btn btn-outline-danger px-4 rounded-pill">View Donor List</a>
          <a href="index.php" class="btn btn-danger px-4 rounded-pill">Back to Home</a>
        </div>
      </div>
    </div>
  <?php else: ?>

    <div class="text-center mb-5">
      <h1 class="fw-bold" style="font-family:'Outfit',sans-serif;letter-spacing:-0.03em;">
        Become a <span class="text-gradient-red">Donor</span>
      </h1>
      <p class="text-muted">Register to join the KUET blood donor community. It takes just 2 minutes.</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger fw-semibold shadow-sm rounded-3">
        <i class="ti ti-alert-circle"></i> <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
      
      <!-- Multi-step form visual indicator -->
      <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
        <div class="step-indicator">
          <div class="step-dot active" id="dot-1">1</div>
          <div class="step-line"></div>
          <div class="step-dot" id="dot-2">2</div>
        </div>
      </div>

      <div class="card-body p-4 p-md-5 pt-0">
        <form method="POST" action="register.php" id="reg-form" novalidate>
          <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

          <!-- STEP 1: Basic Info -->
          <div id="reg-step-1" class="reveal">
            <h5 class="fw-bold mb-4" style="font-family:'Outfit',sans-serif;"><i class="ti ti-id"></i> Basic Information</h5>
            
            <div class="row g-4">
              <div class="col-md-12">
                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="reg-name" class="form-control form-control-lg" placeholder="e.g. John Doe" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                <div class="invalid-feedback">Please enter your full name.</div>
              </div>
              
              <div class="col-md-6">
                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted border-end-0" style="border-radius:.6rem 0 0 .6rem;">+88</span>
                  <input type="tel" name="phone" id="reg-phone" class="form-control form-control-lg border-start-0" placeholder="01XXXXXXXXX" pattern="01[3-9][0-9]{8}" required value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" style="border-radius:0 .6rem .6rem 0;">
                  <div class="invalid-feedback">Enter a valid 11-digit phone number.</div>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Email Address <span class="text-muted fw-normal">(Optional)</span></label>
                <input type="email" name="email" class="form-control form-control-lg" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
              </div>

              <div class="col-12 mt-5 text-end">
                <button type="button" class="btn btn-danger btn-lg px-5 rounded-pill" id="reg-next">
                  Continue <i class="ti ti-arrow-right"></i>
                </button>
              </div>
            </div>
          </div>

          <!-- STEP 2: Medical & Location -->
          <div id="reg-step-2" style="display:none;" class="reveal">
            <h5 class="fw-bold mb-4" style="font-family:'Outfit',sans-serif;"><i class="ti ti-heart-rate-monitor"></i> Medical &amp; Location details</h5>
            
            <div class="row g-4">
              <div class="col-md-6">
                <label class="form-label">Blood Group <span class="text-danger">*</span></label>
                <select name="blood_group" id="reg-blood" class="form-select form-select-lg" required>
                  <option value="">Select Blood Group…</option>
                  <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g): ?>
                    <option value="<?= $g ?>" <?= (($_POST['blood_group']??'') === $g) ? 'selected' : '' ?>><?= $g ?></option>
                  <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Please select your blood group.</div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Current Area/Zone <span class="text-danger">*</span></label>
                <select name="area" id="reg-area" class="form-select form-select-lg" required>
                  <option value="">Select Area…</option>
                  <?php
                  $areas = mysqli_query($conn, "SELECT area_name FROM areas ORDER BY area_name");
                  while ($row = mysqli_fetch_assoc($areas)) {
                      $a = htmlspecialchars($row['area_name']);
                      $sel = (($_POST['area']??'') === $a) ? 'selected' : '';
                      echo "<option value=\"$a\" $sel>$a</option>";
                  }
                  ?>
                </select>
                <div class="invalid-feedback">Please select your current area.</div>
              </div>

              <div class="col-md-12">
                <label class="form-label">Date of Last Donation <span class="text-muted fw-normal">(If ever)</span></label>
                <input type="date" name="last_donated" class="form-control form-control-lg" max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($_POST['last_donated'] ?? '') ?>">
              </div>

              <div class="col-md-12">
                <div class="p-3 rounded-3" style="background:var(--success-soft);border:1px solid rgba(45,106,79,0.2);">
                  <div class="form-check form-switch fs-5">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_available" id="is_avail" checked>
                    <label class="form-check-label fw-bold" for="is_avail" style="font-family:'Outfit',sans-serif;">I am currently available to donate</label>
                  </div>
                  <p class="small text-muted mb-0 mt-1" style="margin-left:2.5rem;">Turn this off if you're sick, out of town, or have donated within the last 3 months.</p>
                </div>
              </div>

              <div class="col-12 mt-4 text-center">
                <p class="small text-muted mb-3">By registering, you agree to make your contact number visible to those searching for blood.</p>
              </div>

              <div class="col-12 d-flex justify-content-between mt-2">
                <button type="button" class="btn btn-outline-secondary btn-lg px-4 rounded-pill" id="reg-back">
                  <i class="ti ti-arrow-left"></i> Back
                </button>
                <button type="submit" class="btn btn-danger btn-lg px-5 rounded-pill fw-bold">
                  <i class="ti ti-check"></i> Complete Registration
                </button>
              </div>
            </div>
          </div>

        </form>
      </div>
    </div>
  <?php endif; ?>

</div>

<?php require_once 'includes/footer.php'; ?>
