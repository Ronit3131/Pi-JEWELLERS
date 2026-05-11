<?php
require_once('admin_auth.php');
include(__DIR__ . "/../includes/db.php");
if (!isset($_SESSION['admin_email'])) { header("Location: adminsignin.php"); 
exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $order_id = intval($_POST['order_id']);
    $order_status = mysqli_real_escape_string($conn, $_POST['order_status'] ?? 'pending');
    $payment_status = mysqli_real_escape_string($conn, $_POST['payment_status'] ?? 'pending');
    $tracking = mysqli_real_escape_string($conn, $_POST['tracking'] ?? '');

    $q = "UPDATE orders SET order_status='$order_status', payment_status='$payment_status', payment_reference = CONCAT(IFNULL(payment_reference,''), ' | admin:tracking:$tracking') WHERE id=$order_id";
    mysqli_query($conn, $q);

    header("Location: orders.php");
    exit();
}
