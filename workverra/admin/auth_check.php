<?php
/* =========================================
   WORKVERRA — ADMIN AUTH GUARD
   admin/auth_check.php
   Include this at the top of every admin page
   ========================================= */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
