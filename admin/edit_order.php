<?php
require_once('admin_auth.php');
include("../includes/db.php");

$id = intval($_GET['id']);

$order = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM orders WHERE id=$id"));

if(isset($_POST['update'])){

$name = $_POST['name'];
$phone = $_POST['phone'];
$status = $_POST['status'];

mysqli_query($conn,"
UPDATE orders SET 
name='$name',
phone='$phone',
status='$status'
WHERE id=$id
");

header("Location: orders.php");
exit();
}
?>

<h2>Edit Order #<?php echo $id; ?></h2>

<form method="POST">

<input type="text" name="name" value="<?php echo $order['name']; ?>"><br><br>

<input type="text" name="phone" value="<?php echo $order['phone']; ?>"><br><br>

<select name="status">
<option value="placed">Placed</option>
<option value="shipped">Shipped</option>
<option value="out for delivery">Out for Delivery</option>
<option value="delivered">Delivered</option>
</select><br><br>

<button name="update">Update</button>

</form>