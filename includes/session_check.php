<?php
session_start();

/* =========================
PREVENT BACK BUTTON CACHE
========================= */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* =========================
SESSION CHECK
========================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}
?>