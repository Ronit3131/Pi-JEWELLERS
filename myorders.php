<?php
require(__DIR__ . "/includes/user_auth.php");

include("includes/db.php");

// ✅ Get user_id from session
$user_id = $_SESSION['user_id'] ?? 0;

if($user_id == 0){
    header("Location: signin1.php");
    exit();
}

// ✅ Simple query (no stmt)
$sql = "SELECT * FROM orders WHERE user_id=$user_id ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

// ❌ Optional safety check
if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>My Orders</title>
<link rel="stylesheet" href="css/orders.css?v=<?php echo time(); ?>">

<style>
body{background:#f6f6f6;font-family:Arial;}

.order-card{
background:#fff;
border-radius:12px;
padding:20px;
margin-bottom:20px;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.order-header{
display:flex;
justify-content:space-between;
margin-bottom:15px;
border-bottom:1px solid #eee;
padding-bottom:10px;
}

.order-products{
margin-top:10px;
}

.product-box{
display:flex;
align-items:center;
margin-bottom:10px;
}

.product-box img{
width:60px;
height:60px;
border-radius:8px;
margin-right:12px;
object-fit:cover;
}

.order-actions{
margin-top:10px;
}

.order-status{
font-weight:bold;
color:#9A0162;
margin-bottom:10px;
}

.action-btn{
padding:6px 12px;
border-radius:6px;
color:#fff;
text-decoration:none;
margin-right:5px;
display:inline-block;
font-size:13px;
}

.cancel{background:red;}
.replace{background:#9A0162;}
.invoice{background:black;}
.view{background:#333;}
.expired{color:gray;font-size:12px;}
</style>

</head>

<body>

<?php include("includes/navbar.php"); ?>

<main class="orders-wrap">

<h2>My Orders</h2>

<?php if($result->num_rows == 0): ?>

<p>You have not placed any orders yet.</p>
<a href="index1.php" class="action-btn replace">Start Shopping</a>

<?php else: ?>

<?php while($row = $result->fetch_assoc()): ?>

<div class="order-card">

<!-- HEADER -->
<div class="order-header">
<div>
<b>Order</b>
<?php if(!empty($row['replacement_for']) && $row['replacement_for'] > 0): ?>
    <span style="font-size: 11px; background: #9A0162; color: #fff; padding: 2px 6px; border-radius: 4px; vertical-align: middle; margin-left: 5px;">Replacement</span>
<?php endif; ?>
<br>
<small><?php echo date("d M Y", strtotime($row['created_at'])); ?></small>
</div>

<div>
<b>₹<?php echo number_format($row['total'],2); ?></b><br>
<small><?php echo htmlspecialchars($row['payment_method']); ?></small>
</div>
</div>

<!-- STATUS -->
<div class="order-status">
<?php
$status = $row['payment_status'];

if($status == "paid"){
    echo "Paid";
}
elseif($status == "awaiting_verification"){
    echo "Pending";
}
else{
    echo "COD";
}

echo " | ".$row['status'];
?>
</div>

<!-- PRODUCTS -->
<div class="order-products">

<?php
$order_id = $row['id'];

$item_query = mysqli_query($conn,"
SELECT oi.*, p.name, p.image 
FROM order_items oi
JOIN products p ON oi.product_id = p.id
WHERE oi.order_id = $order_id
");

while($item = mysqli_fetch_assoc($item_query)):

$img = !empty($item['image']) ? "img/".$item['image'] : "img/placeholder.jpg";
?>

<div class="product-box">

<img src="<?php echo $img; ?>">

<div>
<b><?php echo htmlspecialchars($item['name']); ?></b><br>

<?php
// per unit price
$unitPrice = $item['price'] ?? 0;

// total price
$totalPrice = $unitPrice * $item['quantity'];
?>

Price: ₹<?php echo number_format($unitPrice,2); ?><br>
Qty: <?php echo $item['quantity']; ?><br>

<small style="color:#555;">
Total: ₹<?php echo number_format($totalPrice,2); ?>
</small>

</div>

</div>

<?php endwhile; ?>

</div>

<!-- ACTIONS -->
<div class="order-actions">


<a href="order_details.php?order_id=<?php echo $row['id']; ?>" class="action-btn view">
View
</a>

</div>

</div>

<?php endwhile; ?>

<?php endif; ?>

</main>

<?php include("includes/footer.html"); ?>

</body>
</html>