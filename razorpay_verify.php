<?php
require("includes/user_auth.php");
include("includes/db.php");
include("includes/razorpay_config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = intval($_POST['order_id']);
    $razorpay_payment_id = $_POST['razorpay_payment_id'];
    $razorpay_order_id = $_POST['razorpay_order_id'];
    $razorpay_signature = $_POST['razorpay_signature'];
    
    // Cryptographic signature check
    $generated_signature = hash_hmac('sha256', $razorpay_order_id . "|" . $razorpay_payment_id, $razorpay_key_secret);
    
    if (hash_equals($generated_signature, $razorpay_signature)) {
        // Payment successful!
        $stmt = $conn->prepare("UPDATE orders SET payment_status='paid', razorpay_payment_id=?, razorpay_signature=?, payment_reference=CONCAT(IFNULL(payment_reference,''), ' | Razorpay: ', ?) WHERE id=?");
        $stmt->bind_param("sssi", $razorpay_payment_id, $razorpay_signature, $razorpay_payment_id, $order_id);
        $stmt->execute();
        
        // Clear cart now that payment is confirmed
        mysqli_query($conn, "DELETE FROM cart WHERE user_id={$_SESSION['user_id']}");
        
        header("Location: order_success.php?order_id=$order_id");
        exit();
    } else {
        die("Payment verification failed. Signature mismatch. Possible hacking attempt.");
    }
} else {
    die("Invalid request");
}
?>
