<?php
include("includes/db.php");

$query1 = "ALTER TABLE orders ADD COLUMN razorpay_order_id VARCHAR(255) NULL AFTER payment_reference";
$query2 = "ALTER TABLE orders ADD COLUMN razorpay_payment_id VARCHAR(255) NULL AFTER razorpay_order_id";
$query3 = "ALTER TABLE orders ADD COLUMN razorpay_signature VARCHAR(255) NULL AFTER razorpay_payment_id";

$conn->query($query1);
$conn->query($query2);
$conn->query($query3);

echo "Columns added.";
?>
