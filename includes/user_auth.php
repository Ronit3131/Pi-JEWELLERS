<?php
if (session_status() === PHP_SESSION_NONE) {
    // Basic session security settings (should ideally be in php.ini, but setting here locally)
    ini_set('session.use_only_cookies', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_httponly', 1);

    session_start();
}

/* =========================
PREVENT BACK BUTTON CACHE
========================= */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

/* =========================
CHECK USER LOGIN
========================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: signin1.php");
    exit();
}

/* =========================
SESSION SECURITY: IP ADDRESS 
AND USER AGENT CHECK
========================= */
if (!isset($_SESSION['user_agent'])) {
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
} elseif ($_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
    // Possible session hijacking, destroy session and force login
    session_unset();
    session_destroy();
    header("Location: signin1.php");
    exit();
}
?>
