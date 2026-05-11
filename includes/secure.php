<?php

// ✅ Start session safely
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 🔒 Disable cache (IMPORTANT)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// ✅ Check login
if (empty($_SESSION['user_email'])) {
    header("Location: signin1.php");
    exit();
}
?>