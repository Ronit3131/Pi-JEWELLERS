<?php
if (session_status() === PHP_SESSION_NONE) {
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
   CHECK ADMIN LOGIN
   ========================= */
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminsingin.php");
    exit();
}

/* =========================
SESSION SECURITY
========================= */
if (!isset($_SESSION['admin_user_agent'])) {
    $_SESSION['admin_user_agent'] = $_SERVER['HTTP_USER_AGENT'];
} elseif ($_SESSION['admin_user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
    session_unset();
    session_destroy();
    header("Location: adminsingin.php");
    exit();
}
?>
