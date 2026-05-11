<?php
include("includes/db.php");

if(!isset($_GET['id'])){
    die("Invalid request");
}

$id = intval($_GET['id']);

// IMPORTANT: only cancel if status = Placed
$query = "UPDATE orders SET status='Cancelled' WHERE id=$id AND status='Placed'";

if(mysqli_query($conn, $query)){
    if(mysqli_affected_rows($conn) > 0){
        echo "<script>
        alert('Order Cancelled Successfully');
        window.location='myorders.php';
        </script>";
    } else {
        echo "<script>
        alert('Order cannot be cancelled');
        window.location='myorders.php';
        </script>";
    }
} else {
    echo "Error: " . mysqli_error($conn);
}
?>