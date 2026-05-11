<?php
require(__DIR__ . "/includes/user_auth.php");
include("includes/db.php");

$order_id = intval($_GET['order_id'] ?? 0);

if (!$order_id) {
    die("Invalid order.");
}

$orderQuery = mysqli_query($conn,"
SELECT * FROM orders 
WHERE id = $order_id 
LIMIT 1
");

if(!$orderQuery){
    die("SQL Error: " . mysqli_error($conn));
}

if(mysqli_num_rows($orderQuery) == 0){
    echo "<h2>Order not found (ID: $order_id)</h2>";
    exit();
}

$order = mysqli_fetch_assoc($orderQuery);

$order_items = mysqli_query($conn,"
SELECT oi.*, p.image
FROM order_items oi
LEFT JOIN products p ON oi.product_id = p.id
WHERE oi.order_id = $order_id
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Order Success</title>

<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/footer.css">

<style>

body{
font-family:Arial;
background:#f4f4f4;
margin:0;
}

main{
max-width:900px;
margin:40px auto;
background:white;
padding:25px;
border-radius:10px;
}

.success{
background:#e8f5e9;
color:#2e7d32;
padding:12px;
border-radius:6px;
margin-bottom:20px;
font-weight:bold;
}

.order-product{
display:flex;
gap:15px;
padding:15px 0;
border-bottom:1px solid #eee;
align-items:center;
}

.product-img{
width:90px;
height:90px;
object-fit:cover;
border-radius:8px;
border:1px solid #ddd;
}

.total-box{
font-size:20px;
font-weight:bold;
margin-top:20px;
}

.btn{
background:#9A0162;
color:white;
padding:10px 15px;
border-radius:6px;
text-decoration:none;
display:inline-block;
margin-top:20px;
border:none;
cursor:pointer;
}

.tracking-box{
background:#fff;
padding:25px;
border-radius:12px;
margin-top:25px;
border:1px solid #eee;
position:relative;
}

.tracking-box::before{
content:"";
position:absolute;
top:65px;
left:8%;
width:84%;
height:4px;
background:#ddd;
}

.step{
display:inline-block;
width:24%;
text-align:center;
position:relative;
z-index:1;
}

.circle{
width:35px;
height:35px;
border-radius:50%;
background:#ccc;
color:white;
display:flex;
align-items:center;
justify-content:center;
margin:auto;
font-weight:bold;
}

.step.active .circle{
background:#9A0162;
}

.label{
margin-top:10px;
font-size:14px;
}

.label small{
color:#777;
font-size:12px;
}

/* POPUP */
.modal{
display:none;
position:fixed;
z-index:999;
left:0;
top:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.5);
}

.modal-content{
background:#fff;
margin:5% auto;
padding:20px;
width:90%;
max-width:600px;
border-radius:10px;
position:relative;
}

.close-btn{
position:absolute;
right:15px;
top:10px;
font-size:22px;
cursor:pointer;
}

.payment-box{
background:#f8f9fb;
padding:15px;
border-radius:8px;
margin-top:20px;
border:1px solid #eee;
}

.qr-img{
width:200px;
margin-top:10px;
border-radius:8px;
}

</style>
</head>

<body>

<?php include("includes/navbar.php"); ?>

<main>

<div class="success">
✔ Order placed successfully!
</div>

<h2>Order Confirmed</h2>

<p><strong>Total Paid:</strong> ₹<?php echo number_format($order['total'] ?? 0,2); ?></p>

<h3>Order Items</h3>

<?php while($item = mysqli_fetch_assoc($order_items)): 
$image = !empty($item['image']) ? $item['image'] : "placeholder.jpg";
$unit = ($item['quantity'] > 0) ? ($item['subtotal'] / $item['quantity']) : 0;
?>

<div class="order-product">
<img src="img/<?php echo htmlspecialchars($image); ?>" class="product-img">
<div>
<strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
Qty: <?php echo $item['quantity']; ?><br>
Price: ₹<?php echo number_format($unit,2); ?><br>
Subtotal: ₹<?php echo number_format($item['subtotal'],2); ?>
</div>
</div>

<?php endwhile; ?>

<div class="total-box">
Total Paid: ₹<?php echo number_format($order['total'] ?? 0,2); ?>
</div>

<!-- 🔥 TRACK BUTTON -->
<button onclick="openTracking()" class="btn">Track Order</button>

<?php
// ✅ TRACKING VARIABLES (GLOBAL FOR POPUP)

$orderDate = strtotime($order['created_at'] ?? date("Y-m-d"));
$expectedDate = date("d M Y", strtotime("+7 days", $orderDate));

$status = strtolower(trim($order['status'] ?? "placed"));

// fix replacement
if(strpos($status,'approved') !== false){
    $status = "delivered";
}

// status mapping
$currentStatus = "";

if($status == "placed"){
    $currentStatus = "Placed";
}
elseif($status == "shipped"){
    $currentStatus = "Shipped";
}
elseif($status == "out for delivery"){
    $currentStatus = "Out for Delivery";
}
elseif($status == "delivered"){
    $currentStatus = "Delivered";
}

// steps
$steps = ["Placed","Shipped","Out for Delivery","Delivered"];

// dates
$dates = [
    "Placed" => $order['created_at'] ?? '',
    "Shipped" => $order['shipped_at'] ?? '',
    "Out for Delivery" => $order['out_for_delivery_at'] ?? '',
    "Delivered" => $order['delivered_at'] ?? ''
];

// current index
$currentIndex = array_search($currentStatus, $steps);
if($currentIndex === false) $currentIndex = 0;
?>
<!-- POPUP -->
<div id="trackingModal" class="modal">
<div class="modal-content">

<span class="close-btn" onclick="closeTracking()">&times;</span>

<h3>📦 Order Tracking</h3>

<?php if($status!="delivered"): ?>
<p>Expected Delivery: <strong><?php echo $expectedDate; ?></strong></p>
<?php else: ?>
<p style="color:green;font-weight:bold;">✔ Delivered Successfully</p>
<?php endif; ?>

<div class="tracking-box">
<?php
foreach($steps as $i=>$step){
$active=$i<=$currentIndex;

echo "<div class='step ".($active?'active':'')."'>
<div class='circle'>".($active?'✔':$i+1)."</div>
<div class='label'><strong>$step</strong><br>";

if(!empty($dates[$step])){
echo "<small>".date("d M, h:i A",strtotime($dates[$step]))."</small>";
}

echo "</div></div>";
}
?>
</div>

</div>
</div>

<div class="payment-box">
<h3>Payment Method: <?php echo $order['payment_method'] ?? 'N/A'; ?></h3>
</div>

<a href="index1.php" class="btn">Continue Shopping</a>

</main>

<script>
function openTracking(){
document.getElementById("trackingModal").style.display="block";
}
function closeTracking(){
document.getElementById("trackingModal").style.display="none";
}
window.onclick=function(e){
let m=document.getElementById("trackingModal");
if(e.target==m){m.style.display="none";}
}
</script>

</body>
</html>