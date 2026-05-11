<?php
include("../includes/db.php");

$id = intval($_GET['id']);

mysqli_query($conn,"
UPDATE orders 
SET 
    replace_status='pickup_scheduled',
    pickup_scheduled_at = NOW()
WHERE id=$id
");

header("Location: orders.php");
exit();
?>