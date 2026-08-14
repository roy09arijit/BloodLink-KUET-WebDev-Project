<?php
/* ============================================================
   FILE: login.php
   PURPOSE: Admin login v2.0
   ============================================================ */
require_once 'includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$page_title = 'Admin Login';

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: admin/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        $error = "Both username and password are required.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, password FROM admins WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Check password hash (or plaintext fallback for old setup)
            if (password_verify($password, $row['password']) || $password === $row['password']) {
                // If it's plaintext, update to hash immediately
                if ($password === $row['password'] && !password_get_info($row['password'])['algo']) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    mysqli_query($conn, "UPDATE admins SET password = '$newHash' WHERE id = " . $row['id']);
                }

                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['admin_user'] = $username;
                header('Location: admin/dashboard.php');
                exit;
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "Admin user not found.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — BloodLink KUET</title>
  
  <!-- Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=Inter:wght@400;500&display=swap">
  
  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  
  <!-- Tabler Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <script>
    (function() {
      const t = localStorage.getItem('bl-theme') || 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100" style="background:var(--bg-section);">

  <div class="container" style="max-width:480px;">
    
    <!-- Logo & Title -->
    <div class="text-center mb-4 reveal">
      <a href="index.php" class="d-inline-block text-decoration-none">
        <div class="bg-white p-3 rounded-circle shadow-sm mx-auto mb-3" style="width:80px;height:80px;">
          <img src="assets/images/logo.png" alt="KUET Logo" class="img-fluid" style="object-fit:contain;height:100%;">
        </div>
      </a>
      <h2 class="fw-bold" style="font-family:'Outfit',sans-serif;color:var(--text-primary);letter-spacing:-0.03em;">
        BloodLink <span class="text-gradient-red">Admin</span>
      </h2>
      <p style="color:var(--text-muted);">Secure access for system administrators</p>
    </div>

    <!-- Login Card -->
    <div class="card shadow-lg border-0 rounded-4 p-4 p-md-5 reveal-scale">
      <?php if ($error): ?>
        <div class="alert alert-danger mb-4 fw-semibold border-0" style="background:var(--crimson-soft);color:var(--crimson);">
          <i class="ti ti-alert-circle"></i> <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="login.php">
        <div class="mb-4">
          <label class="form-label" for="username">Admin Username</label>
          <div class="input-group">
            <span class="input-group-text bg-transparent border-end-0" style="border-radius:.6rem 0 0 .6rem;">
              <i class="ti ti-user text-muted"></i>
            </span>
            <input type="text" name="username" id="username" class="form-control form-control-lg border-start-0 ps-0" placeholder="e.g. admin" required autofocus>
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label" for="password">Password</label>
          <div class="input-group">
            <span class="input-group-text bg-transparent border-end-0" style="border-radius:.6rem 0 0 .6rem;">
              <i class="ti ti-lock text-muted"></i>
            </span>
            <input type="password" name="password" id="password" class="form-control form-control-lg border-start-0 border-end-0 ps-0" placeholder="••••••••" required>
            <button class="btn border border-start-0 password-toggle" type="button" data-target="password" style="border-radius:0 .6rem .6rem 0;">
              <i class="ti ti-eye"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-danger btn-lg w-100 rounded-pill fw-bold mb-3 mt-2 shadow-sm">
          <i class="ti ti-login"></i> Secure Login
        </button>

        <div class="text-center">
          <a href="index.php" class="text-muted text-decoration-none small" style="transition:color var(--transition);" onmouseover="this.style.color='var(--crimson)'" onmouseout="this.style.color=''">
            <i class="ti ti-arrow-left"></i> Back to Public Site
          </a>
        </div>
      </form>
    </div>

  </div>

  <script src="assets/js/main.js"></script>
</body>
</html>
