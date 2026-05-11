<?php
session_start();

/* =========================
PREVENT BACK BUTTON CACHE
========================= */
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

/* 
CHECK LOGIN
 */
if (!isset($_SESSION['user_email'])) {
    header("Location: signin1.php");
    exit();
}
?>