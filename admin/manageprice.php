<?php
require_once('admin_auth.php');
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsignin.php");
    exit();
}

/* FETCH DATA */
$metal_query = "SELECT * FROM metal_rates";
$metal_result = mysqli_query($conn, $metal_query);

$diamond_query = "SELECT * FROM diamond_rates";
$diamond_result = mysqli_query($conn, $diamond_query);

/* UPDATE METAL PRICE */
if (isset($_POST['update_metal'])) {
    $id = intval($_POST['id']);
    $rate = floatval($_POST['rate']);

    mysqli_query($conn, "UPDATE metal_rates SET rate_per_gram='$rate' WHERE id='$id'");
}

/* UPDATE DIAMOND PRICE */
if (isset($_POST['update_diamond'])) {
    $id = intval($_POST['id']);
    $rate = floatval($_POST['rate']);

    mysqli_query($conn, "UPDATE diamond_rates SET price_per_carat='$rate' WHERE id='$id'");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<a href="admindashboard.php" 
style="
display:inline-block;
margin-bottom:15px;
padding:8px 14px;
background:#9A0162;
color:white;
text-decoration:none;
border-radius:6px;
font-size:14px;
"
onmouseover="this.style.background='#7a014f'"
onmouseout="this.style.background='#9A0162'"
>
← Back to Dashboard
</a>
<title>Manage Prices</title>

<style>
.container{ padding:20px; }
h2{ color:#9A0162; margin-bottom:15px; }

.section{
background:white;
padding:20px;
margin-bottom:20px;
border-radius:8px;
box-shadow:0 2px 6px rgba(0,0,0,0.1);
}

table{
width:100%;
border-collapse:collapse;
}

table th, table td{
padding:10px;
border:1px solid #ddd;
text-align:left;
}

table th{
background:#9A0162;
color:white;
}

.btn{
padding:6px 12px;
color:white;
background:#9A0162;
border:none;
border-radius:4px;
cursor:pointer;
}

.btn:hover{
background:#7a014f;
}

input{
padding:5px;
width:100px;
}
</style>

</head>

<body>

<div class="container">

<!-- ================= METAL PRICES ================= -->
<div class="section">

<h2>Gold & Platinum Prices</h2>

<table>
<thead>
<tr>
<th>ID</th>
<th>Metal</th>
<th>Rate (₹/g)</th>
<th>Update</th>
</tr>
</thead>

<tbody>

<?php while ($row = mysqli_fetch_assoc($metal_result)): ?>

<tr>
<form method="POST">

<td><?php echo $row['id']; ?></td>

<td><?php echo ucfirst($row['metal_type']); ?></td>

<td>
<input type="number" step="0.01" name="rate" value="<?php echo $row['rate_per_gram']; ?>">
</td>

<td>
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<button type="submit" name="update_metal" class="btn">Update</button>
</td>

</form>
</tr>

<?php
endwhile; ?>

</tbody>
</table>

</div>

<!-- ================= DIAMOND PRICES ================= -->
<div class="section">

<h2>Diamond Prices</h2>

<table>
<thead>
<tr>
<th>ID</th>
<th>Cut</th>
<th>Color</th>
<th>Clarity</th>
<th>Price (₹/carat)</th>
<th>Update</th>
</tr>
</thead>

<tbody>

<?php while ($row = mysqli_fetch_assoc($diamond_result)): ?>

<tr>
<form method="POST">

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['cut']; ?></td>

<td><?php echo $row['color']; ?></td>

<td><?php echo $row['clarity']; ?></td>

<td>
<input type="number" step="0.01" name="rate" value="<?php echo $row['price_per_carat']; ?>">
</td>

<td>
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<button type="submit" name="update_diamond" class="btn">Update</button>
</td>

</form>
</tr>

<?php
endwhile; ?>

</tbody>
</table>

</div>

</div>

</body>
</html>>
</table>

</div>



</div>

</body>
</html>