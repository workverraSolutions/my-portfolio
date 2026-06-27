// =========================
// core/auth.php
// =========================
<?php
session_start();

function isAdmin() {
    return isset($_SESSION['admin_logged_in']);
}

function requireAdmin() {
    if (!isAdmin()) {
        header("Location: login.php");
        exit;
    }
}
?>
