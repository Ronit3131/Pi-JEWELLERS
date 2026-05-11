<?php
include("includes/db.php");

$res = mysqli_query($conn, "SELECT * FROM metal_rates");

while($row = mysqli_fetch_assoc($res)){
    echo $row['metal_type'] . " : ₹" . $row['rate_per_gram'] . "<br>";
}
?>