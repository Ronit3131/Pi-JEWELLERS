<?php
include("../includes/db.php");

$id = intval($_GET['id']);
$status = $_GET['status'] ?? '';

if(!$id || !$status){
    die("Invalid request");
}

/* UPDATE STATUS */
mysqli_query($conn,"
UPDATE orders 
SET status='$status'
WHERE id=$id
");

/* OPTIONAL: ADD TIMESTAMP */
if($status == "Processed"){ // Assuming 'Processed' means confirmed
    // Fetch user email for notification
    $orderQ = mysqli_query($conn, "SELECT email, name FROM orders WHERE id=$id");
    if($orderRow = mysqli_fetch_assoc($orderQ)){
        include_once("../includes/mail_helper.php");
        $u_email = $orderRow['email'];
        $u_name = $orderRow['name'];
        send_pi_mail($u_email, "Order Confirmed!", "<h2>Good news $u_name!</h2><p>Your order has been confirmed and is being processed.</p>");
    }
}
elseif($status == "Shipped"){
    mysqli_query($conn,"UPDATE orders SET shipped_at=NOW() WHERE id=$id");
    // Notify User
    $orderQ = mysqli_query($conn, "SELECT email, name FROM orders WHERE id=$id");
    if($orderRow = mysqli_fetch_assoc($orderQ)){
        include_once("../includes/mail_helper.php");
        send_pi_mail($orderRow['email'], "Order Shipped!", "<p>Your order has been shipped and is on its way!</p>");
    }
}
elseif($status == "Out for Delivery"){
    mysqli_query($conn,"UPDATE orders SET out_for_delivery_at=NOW() WHERE id=$id");
}
elseif($status == "Delivered"){
    mysqli_query($conn,"UPDATE orders SET delivered_at=NOW() WHERE id=$id");
    // Notify User
    $orderQ = mysqli_query($conn, "SELECT email, name FROM orders WHERE id=$id");
    if($orderRow = mysqli_fetch_assoc($orderQ)){
        include_once("../includes/mail_helper.php");
        send_pi_mail($orderRow['email'], "Order Delivered!", "<h2>Delivered!</h2><p>Your order has been successfully delivered. We hope you love your new jewellery!</p>");
    }
}

header("Location:orders.php");
exit();