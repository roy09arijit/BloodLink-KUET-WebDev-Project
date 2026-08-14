<?php
/* ============================================================
   FILE: includes/db.php
   PURPOSE: Database connection (include this in every page)
   ============================================================ */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change for production
define('DB_PASS', '');           // Change for production
define('DB_NAME', 'bloodlink_kuet');

$conn = mysqli_connect("localhost", "root", "", "bloodlink_kuet");

if (!$conn) {
    die('<p style="color:red;font-family:sans-serif;padding:2rem">
        Database connection failed: ' . mysqli_connect_error() . '
    </p>');
}

mysqli_set_charset($conn, 'utf8mb4');
?>