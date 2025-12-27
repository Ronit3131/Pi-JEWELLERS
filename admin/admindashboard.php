<?php
session_start();
include("../includes/db.php"); // Correct path

// Restrict access to admin only
if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsingin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<style>
body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
.container { max-width: 1000px; margin: auto; }
h1 { color: #9A0162; margin-bottom: 20px; }
.dashboard-links { display: flex; flex-wrap: wrap; gap: 20px; }
.dashboard-links a { display: block; background: #9A0162; color: #fff; text-decoration: none; padding: 15px 20px; border-radius: 6px; flex: 1 1 200px; text-align: center; transition: 0.3s; }
.dashboard-links a:hover { background: #7a014f; }
</style>
</head>
<body>

<div class="container">
    <h1>Welcome, Admin</h1>
    <div class="dashboard-links">
        <a href="managedimond.php">Manage Diamond Products</a>
        <a href="managegold.php">Manage Gold Products</a>
        <a href="manageplatinum.php">Manage Platinum Products</a>
        <a href="managecart.php">Manage Cart</a>
        <a href="managecontact.php">Manage Contact Messages</a>
        <a href="adminlogout.php">Logout</a>
    </div>
</div>

</body>
</html>
