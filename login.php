<?php
/* ============================================================
   FILE: login.php
   PURPOSE: Admin login — session-based with "Remember Me" cookie
   ============================================================ */

session_start();
require_once 'includes/db.php';

// Already logged in → dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: admin/dashboard.php');
    exit;
}

// Auto-login from remember-me cookie
if (isset($_COOKIE['admin_remember'])) {
    $token = $_COOKIE['admin_remember'];
    $stmt  = mysqli_prepare($conn, "SELECT id, username FROM admins WHERE username = ?");
    mysqli_stmt_bind_param($stmt, 's', $token);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($res)) {
        $_SESSION['admin_id']   = $row['id'];
        $_SESSION['admin_name'] = $row['username'];
        header('Location: admin/dashboard.php');
        exit;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM admins WHERE username = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $admin  = mysqli_fetch_assoc($result);

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];

            if ($remember) {
                setcookie('admin_remember', $admin['username'], time() + (7 * 24 * 3600), '/', '', false, true);
            }

            header('Location: admin/dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — BloodLink KUET</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body { background: linear-gradient(135deg, #fff0f0 0%, #ffe4e4 100%); min-height: 100vh; }
  </style>
</head>
<body class="d-flex align-items-center py-5">

<div class="container" style="max-width:420px">
  <div class="text-center mb-4 d-flex flex-column align-items-center">
    <div class="bg-white p-2 rounded-3 shadow-sm d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
      <img src="assets/images/logo.png" alt="KUET Logo" class="img-fluid" style="max-height: 100%; object-fit: contain;">
    </div>
    <h2 class="fw-bold text-danger">BloodLink KUET</h2>
    <p class="text-muted small">Admin Panel Login — Authorized personnel only</p>
  </div>

  <div class="card border-0 shadow rounded-3">
    <div class="card-body p-4">

      <?php if ($error): ?>
        <div class="alert alert-danger py-2 small" id="login-err"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="login.php" id="login-form">
        <div class="mb-3">
          <label class="form-label fw-semibold small">Username</label>
          <input type="text" name="username" class="form-control" id="admin-user"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                 placeholder="admin" autofocus required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold small">Password</label>
          <input type="password" name="password" class="form-control" id="admin-pass"
                 placeholder="••••••••" required>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember" style="cursor:pointer">Remember me (7 days)</label>
          </div>
          <span class="text-muted" style="font-size:11px">admin / admin123</span>
        </div>
        <button type="submit" class="btn btn-danger w-100 py-2 fw-semibold">
          <i class="ti ti-login"></i> Login →
        </button>
      </form>

    </div>
  </div>

  <p class="text-center mt-3 small">
    <a href="index.php" class="text-muted">← Back to BloodLink</a>
  </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
</body>
</html>
