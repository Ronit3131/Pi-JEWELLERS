<?php
include("includes/db.php");

// ✅ GET values from form (POST now)
$id = intval($_POST['id'] ?? 0);
$reason = mysqli_real_escape_string($conn, $_POST['reason'] ?? '');

// ❌ Safety check
if(!$id || empty($reason)){
    echo "<script>alert('Invalid Request'); window.history.back();</script>";
    exit();
}

// ✅ UPDATE ORDER
mysqli_query($conn,"
UPDATE orders 
SET 
    replace_request = 1,
    replace_status = 'requested',
    replace_reason = '$reason'
WHERE id = $id
");

// Notify User
$orderQ = mysqli_query($conn, "SELECT email, name FROM orders WHERE id=$id");
if($orderRow = mysqli_fetch_assoc($orderQ)){
    include_once("includes/mail_helper.php");
    $u_email = $orderRow['email'];
    $u_name = $orderRow['name'];
    $subject = "Replacement Request Received";
    $body = "<h2>Hello $u_name,</h2><p>We have received your replacement request.</p><p><strong>Reason:</strong> $reason</p><p>Our team will review your request and get back to you shortly.</p>";
    send_pi_mail($u_email, $subject, $body);
}

// ✅ REDIRECT BACK
echo "<script>
alert('Replacement Request Sent');
window.location='order_details.php?order_id=".$id."';
</script>";
?>