<?php
include("../includes/db.php");

$id = intval($_GET['id']);

mysqli_query($conn,"
UPDATE orders 
SET replace_status='rejected' 
WHERE id=$id
");

echo "<script>
alert('Replacement Rejected');
window.location='orders.php';
</script>";
?>