<?php
require_once('admin_auth.php');
include("../includes/db.php");

if(!isset($_SESSION['admin_email'])){
header("Location: login.php");
exit();
}

$id = intval($_GET['id']);

mysqli_query($conn,"
UPDATE orders
SET payment_status='delivered'
WHERE id=$id
");

header("Location: orders.php");
exit();
