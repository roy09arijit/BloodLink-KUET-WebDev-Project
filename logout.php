<?php
/* ============================================================
   FILE: logout.php
   PURPOSE: Destroy session + clear cookie → redirect to login
   ============================================================ */

session_start();
session_unset();
session_destroy();

// Clear remember-me cookie
setcookie('admin_remember', '', time() - 3600, '/');

header('Location: login.php');
exit;
?>
