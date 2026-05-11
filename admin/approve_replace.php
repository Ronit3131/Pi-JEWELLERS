<?php
include("../includes/db.php");

$id = intval($_GET['id']);

mysqli_query($conn,"
UPDATE orders 
SET 
    replace_status='approved',
    status='Replacement Approved',
    replace_approved_at = NOW()
WHERE id=$id
");

// Notify User
$orderQ = mysqli_query($conn, "SELECT email, name FROM orders WHERE id=$id");
if($orderRow = mysqli_fetch_assoc($orderQ)){
    include_once("../includes/mail_helper.php");
    $u_email = $orderRow['email'];
    $u_name = $orderRow['name'];
    $subject = "Replacement Request Approved!";
    $body = "<h2>Good news $u_name!</h2><p>Your replacement request has been approved.</p><p>We will contact you shortly to arrange the pickup/delivery.</p>";
    send_pi_mail($u_email, $subject, $body);
}

echo "<script>
alert('Replacement Approved');
window.location='orders.php';
</script>";
?>