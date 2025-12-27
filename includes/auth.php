<?php
session_start();

// If user is not logged in, redirect to signin page
if (!isset($_SESSION['user_email'])) {
    header("Location: signin.php");
    exit();
}
?>
