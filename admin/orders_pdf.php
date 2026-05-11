<?php
require_once('admin_auth.php');
include("../includes/db.php");
include("../includes/pricing.php");

/* FETCH ORDERS */
$result = mysqli_query($conn,"SELECT * FROM orders ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>All Orders PDF</title>

<style>
body{
    font-family:Arial;
    font-size:12px;
}

h2{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #ddd;
    padding:6px;
    vertical-align:top;
}

th{
    background:#333;
    color:#fff;
}

/* PRODUCT BOX */
.product-box{
    display:flex;
    gap:5px;
    margin-bottom:5px;
}

.product-box img{
    width:40px;
    height:40px;
    object-fit:cover;
}

.small{
    font-size:11px;
    color:#555;
}
</style>

</head>

<body onload="window.print()">

<h2>All Orders Report</h2>

<table>

<tr>
<th>Order ID</th>
<th>Customer</th>
<th>Products</th>
<th>Total</th>
<th>Payment</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td>#<?php echo $row['id']; ?></td>

<td>
<b><?php echo $row['name']; ?></b><br>
<?php echo $row['email']; ?><br>
<?php echo $row['phone']; ?>
</td>

<!-- PRODUCTS -->
<td>

<?php
$order_id = $row['id'];

$item_query = mysqli_query($conn,"
SELECT oi.*, p.* 
FROM order_items oi
JOIN products p ON oi.product_id = p.id
WHERE oi.order_id = $order_id
");

while($item = mysqli_fetch_assoc($item_query)):

$img = !empty($item['image']) ? "../img/".$item['image'] : "../img/placeholder.jpg";

/* PRICE LOGIC */
$price = 0;

if($item['category'] == 'gold' || $item['category'] == 'platinum'){
    $price = getGoldLivePrice($conn, $item['grams'], $item['karat']);
}
elseif($item['category'] == 'diamond'){
    $rate_q = mysqli_query($conn,"
    SELECT price_per_carat FROM diamond_rates 
    WHERE cut='{$item['cut']}' 
    AND color='{$item['color']}' 
    AND clarity='{$item['clarity']}'
    LIMIT 1
    ");
    $rate = mysqli_fetch_assoc($rate_q);
    $price = ($rate['price_per_carat'] ?? 0) * $item['carat'];
}

$qty = $item['quantity'] ?? 1;
?>

<div class="product-box">

<img src="<?php echo $img; ?>">

<div>
<b><?php echo $item['name']; ?></b><br>
Qty: <?php echo $qty; ?><br>
₹<?php echo number_format($price,2); ?>
</div>

</div>

<?php endwhile; ?>

</td>

<td>₹<?php echo number_format($row['total'],2); ?></td>

<td>
<?php echo $row['payment_method']; ?><br>
<span class="small"><?php echo $row['payment_status']; ?></span>
</td>

<td>
<?php echo $row['status']; ?>

<?php
if(isset($row['replace_request']) && $row['replace_request']==1){
    echo "<br><span class='small'>Replacement Requested</span>";
}
?>
</td>

<td>
<?php echo date("d M Y", strtotime($row['created_at'])); ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</body>
</html>