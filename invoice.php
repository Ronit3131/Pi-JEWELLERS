<?php
require(__DIR__ . "/includes/user_auth.php");
include("includes/db.php");

if(!isset($_GET['id'])){
    die("Invalid request");
}

$id = intval($_GET['id']);

// Get order
$order = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM orders WHERE id=$id
"));

if(!$order){
    die("Order not found");
}

// Get items
$items = mysqli_query($conn,"
SELECT oi.*, p.name 
FROM order_items oi
JOIN products p ON oi.product_id=p.id
WHERE oi.order_id=$id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice</title>

<style>
body{
    font-family: Arial;
    background:#fff;
    margin:0;
    padding:10px;
}

/* MAIN BOX */
.invoice-box{
    max-width:800px;
    margin:auto;
    border:1px solid #ddd;
    padding:15px;
    font-size:13px;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:18px;
    font-weight:bold;
    color:#9A0162;
}

.small{
    font-size:12px;
    color:#555;
}

/* GRID */
.grid{
    display:flex;
    justify-content:space-between;
    margin-top:10px;
}

.box{
    width:48%;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
    font-size:13px;
}

table th, table td{
    border:1px solid #ddd;
    padding:6px;
}

th{
    background:#f5f5f5;
}

/* SUMMARY */
.summary{
    margin-top:10px;
    text-align:right;
}

.summary p{
    margin:3px 0;
}

.free{
    color:green;
    font-weight:bold;
}

.total{
    font-size:16px;
    font-weight:bold;
}

/* FOOTER */
.footer{
    margin-top:10px;
    font-size:12px;
    text-align:center;
    color:#555;
}

hr{
    border:0;
    border-top:1px solid #eee;
    margin:8px 0;
}

/* PRINT FIX */
@media print{
    body{padding:0;}
    .invoice-box{border:none;}
}
</style>

</head>

<body onload="window.print()">

<div class="invoice-box">

<!-- HEADER -->
<div class="header">
<!-- <div class="logo">💎 Pi Jewellers</div> -->
 <div class="pi"
                    style="color:#9A0162; font-family:'Georgia',serif; display:inline-flex; align-items:center; gap:6px; font-style:oblique;">
                    
                    <span style="font-size:80px; font-weight:bold; position:relative; top:-10px;">&pi;</span>
                    <span
                        style="font-size:28px; letter-spacing:4px; text-transform:uppercase; font-weight:550;">Jewellers</span>
                </div>
<div class="small">
Order #: <?php echo $order['id']; ?><br>
<?php echo date("d M Y", strtotime($order['created_at'])); ?>
</div>
</div>

<hr>

<!-- ADDRESS + PAYMENT -->
<div class="grid">

<div class="box">
<b>Ship To:</b><br>
<?php echo $order['name']; ?><br>
<?php echo $order['billing_address']; ?><br>
<?php echo $order['city']; ?>, <?php echo $order['state']; ?> - <?php echo $order['pincode']; ?><br>
India
</div>

<div class="box">
<b>Payment:</b><br>
<?php echo $order['payment_method']; ?><br><br>

<b>Status:</b><br>
<?php echo $order['order_status']; ?>
</div>

</div>

<hr>

<!-- ITEMS -->
<table>
<tr>
<th>Product</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
</tr>

<?php while($item = mysqli_fetch_assoc($items)): ?>
<tr>
<td><?php echo $item['name']; ?></td>
<td><?php echo $item['quantity']; ?></td>
<td>₹<?php echo number_format($item['price'],2); ?></td>
<td>₹<?php echo number_format($item['price'] * $item['quantity'],2); ?></td>
</tr>
<?php endwhile; ?>
</table>

<!-- SUMMARY -->
<div class="summary">

<p>Subtotal: ₹<?php echo number_format($order['subtotal'],2); ?></p>

<p>
Shipping:
<?php if($order['shipping_cost']==0): ?>
<span class="free">FREE</span>
<?php else: ?>
₹<?php echo number_format($order['shipping_cost'],2); ?>
<?php endif; ?>
</p>

<?php if($order['shipping_cost'] > 0): ?>
<p style="color:#9A0162;">
Add ₹<?php echo number_format(50000 - $order['subtotal'],2); ?> more for FREE shipping
</p>
<?php endif; ?>

<p>Tax (3%): ₹<?php echo number_format($order['tax_amount'],2); ?></p>

<hr>

<p class="total">
Grand Total: ₹<?php echo number_format($order['total'],2); ?>
</p>

</div>

<!-- FOOTER -->
<div class="footer">
✔ 100% Certified Jewellery | 🔄 31 Day Exchange | ♻ Lifetime Maintenance<br>
Thank you for shopping with Pi Jewellers 💎
</div>

</div>

</body>
</html>