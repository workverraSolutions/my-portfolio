<?php

// =========================
// ✅ Input Clean Function
// =========================
function cleanInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// =========================
// ✅ Email Validate
// =========================
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// =========================
// ✅ Redirect Helper
// =========================
function redirect($url) {
    header("Location: $url");
    exit;
}

// =========================
// ✅ Safe Output (XSS protection)
// =========================
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// =========================
// ✅ Session Start Safe
// =========================
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

?>