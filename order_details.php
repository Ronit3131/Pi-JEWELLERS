<?php
require(__DIR__ . "/includes/user_auth.php");
include("includes/db.php");

$order_id = intval($_GET['order_id'] ?? 0);

if (!$order_id) {
    die("Invalid order.");
}

$orderQuery = mysqli_query($conn, "
SELECT * FROM orders 
WHERE id = $order_id 
LIMIT 1
");

if (mysqli_num_rows($orderQuery) == 0) {
    echo "<h2>Order not found (ID: $order_id)</h2>";
    exit();
}

$order = mysqli_fetch_assoc($orderQuery);

$order_items = mysqli_query($conn, "
SELECT oi.*, p.image
FROM order_items oi
LEFT JOIN products p ON oi.product_id = p.id
WHERE oi.order_id = $order_id
");

/* STATUS */
$status = strtolower(trim($order['status'] ?? "placed"));
if (strpos($status, 'approved') !== false) {
    $status = "delivered";
}
$newOrder = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT id FROM orders 
WHERE replacement_for = $order_id 
LIMIT 1
"));
// 
$subtotal = $order['subtotal'] ?? 0;
$shipping_cost = $order['shipping_cost'] ?? 0;
$tax_amount = $order['tax_amount'] ?? 0;
$total = $order['total'] ?? 0;

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Order Details</title>

<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/footer.css">

<style>
body{font-family:Arial;background:#f4f4f4;margin:0;}
main{max-width:900px;margin:40px auto;background:white;padding:25px;border-radius:10px;}


/* BUTTON GROUP LAYOUT */
.btn-group{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:20px;
}

/* LEFT SIDE */
.left-actions{
    display:flex;
    flex-direction:column;
}

/* RIGHT SIDE (FIXED POSITION LOOK) */
.right-actions{
    display:flex;
    gap:10px;
}

/* FORM BOX */
.replace-box{
    display:none;
    margin-top:10px;
    padding:12px;
    background:#fafafa;
    border:1px solid #eee;
    border-radius:8px;
    width:260px;
}

/* INPUTS */
.replace-box select,
.replace-box input{
    width:100%;
    padding:7px;
    margin-bottom:8px;
    border:1px solid #ddd;
    border-radius:5px;
}

/* SUBMIT */
.submit-btn{
    width:100%;
    background:#4CAF50;
}
.success{
background:#eef2ff;
color:#333;
padding:12px;
border-radius:6px;
margin-bottom:20px;
font-weight:bold;
}

/* STATUS BADGE */
.status-badge{
display:inline-block;
padding:5px 10px;
border-radius:20px;
font-size:12px;
font-weight:bold;
}

.placed{background:#eee;color:#555;}
.shipped{background:#fff3cd;color:#856404;}
.out{background:#e2e3ff;color:#383d7a;}
.delivered{background:#d4edda;color:#155724;}

.order-product{
display:flex;
gap:15px;
padding:15px 0;
border-bottom:1px solid #eee;
}

.product-img{
width:90px;height:90px;object-fit:cover;border-radius:8px;
}

.total-box{
font-size:20px;font-weight:bold;margin-top:20px;
}

.btn{
background:#9A0162;color:white;padding:10px 15px;border-radius:6px;
border:none;cursor:pointer;margin-top:15px;gap:30px;
}

/* POPUP */
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);}
.modal-content{background:#fff;margin:5% auto;padding:20px;width:90%;max-width:600px;border-radius:10px;position:relative;}
.close-btn{position:absolute;right:15px;top:10px;font-size:22px;cursor:pointer;}

.tracking-box{padding:20px;}
.step{margin-bottom:15px;}
.step strong{display:block;}
hr{
border:none;
border-top:1px dashed #ccc;
margin:10px 0;
}
.subttl{
    font-size:15px;

}
.btn{
    margin-top:10px;
    margin-right:8px;
}
.price-box{
    margin-top:20px;
    padding:15px;
    border:1px solid #eee;
    border-radius:8px;
    background:#fafafa;
}

.price-box p{
    margin:8px 0;
    font-size:15px;
}

.grand-total{
    font-size:20px;
    font-weight:bold;
    color:#000;
}

/* BUTTON GROUP FIX */
.btn-group{
    margin-top:25px;
    display:flex;
    flex-wrap:wrap;
    gap:12px;
}

/* BUTTON IMPROVEMENT */
.btn{
    display:inline-block;
    padding:10px 16px;
    border-radius:6px;
    text-decoration:none;
}

/* COLORS */
.btn.cancel{background:red;}
.btn.return{background:#ff9800;}
.btn.dark{background:#333;}
#replaceFormBox{
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(-10px);}
    to{opacity:1; transform:translateY(0);}
}
</style>
</head>

<body>

<?php include("includes/navbar.php"); ?>

<main>

<div class="success">📦 Order Details</div>

<h2>
    Order
    <?php if (!empty($order['replacement_for']) && $order['replacement_for'] > 0): ?>
        <span style="font-size: 14px; background: #9A0162; color: #fff; padding: 4px 10px; border-radius: 4px; vertical-align: middle; margin-left: 10px;">
            🔁 Replacement Order
        </span>
    <?php
endif; ?>
</h2>
<p>
Status: 
<span class="status-badge <?php echo $status; ?>">
<?php echo ucfirst($status); ?>
</span>
</p>
<!-- STATUS -->
<?php

if (
isset($order['replace_request'])
&& $order['replace_request'] == 1
&& !empty($order['replace_status'])
&& $order['replace_status'] != 'none'
):

?>

<p style="margin-top:10px;">
Replace Status: 
<span style="
background:#fff3cd;
color:#856404;
padding:5px 10px;
border-radius:20px;
font-size:12px;
font-weight:bold;
">
<?php echo ucfirst($order['replace_status']); ?>
</span>
</p>

<?php if ($order['replace_status'] == "requested"): ?>
<p style="color:#555;">⏳ Request sent — waiting for approval</p>
<?php
    endif; ?>

<?php if ($order['replace_status'] == "approved"): ?>
<p style="color:green;">✔ Approved — Pickup will be scheduled</p>
<?php
    endif; ?>

<?php if ($order['replace_status'] == "pickup_scheduled"): ?>
<p style="color:blue;">📦 Pickup scheduled</p>
<?php
    endif; ?>

<?php if ($order['replace_status'] == "picked_up"): ?>
<p style="color:purple;">✔ Item picked up</p>
<?php
    endif; ?>
<?php


    
if (!empty($order['replace_status']) && $order['replace_status'] != "completed"):

?>
<p style="color:#888;">🔄 Replacement in progress</p>
<?php
    endif; ?>

<?php if ($order['replace_status'] == "completed"): ?>
<p style="color:green;">🎉 Replacement completed</p>
<?php
    endif; ?>

<!-- 🔁 SHOW ONLY AFTER COMPLETE -->
<?php if ($newOrder && $order['replace_status'] == "completed"): ?>
<p style="margin-top:10px;">
🔁 Replacement Order: 
<a href="order_details.php?order_id=<?php echo $newOrder['id']; ?>" style="color:#9A0162;">
View Order 
</a>
</p>
<?php
    endif; ?>

<?php
endif; ?>

<!-- replace date expired -->


<p><strong>Total Paid:</strong> ₹<?php echo number_format($order['total'], 2); ?></p>

<h3>Order Items</h3>

<?php while ($item = mysqli_fetch_assoc($order_items)):


    
$image = !empty($item['image']) ? $item['image'] : "placeholder.jpg";
    $unit = ($item['quantity'] > 0) ? ($item['subtotal'] / $item['quantity']) : 0;
?>

<div class="order-product">
<img src="img/<?php echo $image; ?>" class="product-img">
<div>
<strong><?php echo $item['name']; ?></strong><br>
Qty: <?php echo $item['quantity']; ?><br>
Price: ₹<?php echo number_format($unit, 2); ?><br>
Subtotal: ₹<?php echo number_format($item['subtotal'], 2); ?>
</div>
</div>

<?php
endwhile; ?>
<!-- < style="margin-top:20px;border-top:1px solid #eee;padding-top:15px;"> -->
<!-- tracking -->
<button onclick="openTracking()" class="btn">Track Order</button>

<?php
$orderDate = strtotime($order['created_at']);
$expectedDate = date("d M Y", strtotime("+7 days", $orderDate));

if (isset($order['replace_status']) && $order['replace_status'] != 'none') {

    switch ($order['replace_status']) {
        case "requested":
            $currentStatus = "Replacement Approved";
            break;
        case "approved":
            $currentStatus = "Replacement Approved";
            break;
        case "pickup_scheduled":
            $currentStatus = "Pickup Scheduled";
            break;
        case "picked_up":
            $currentStatus = "Picked Up";
            break;
        case "completed":
            $currentStatus = "Delivered";
            break;
        default:
            $currentStatus = "Delivered";
    }

}
else {

    // NORMAL FLOW
    $currentStatus = "Placed";
    if ($status == "shipped")
        $currentStatus = "Shipped";
    elseif ($status == "out for delivery")
        $currentStatus = "Out for Delivery";
    elseif ($status == "delivered")
        $currentStatus = "Delivered";
}

// 🔥 CHECK IF REPLACEMENT ACTIVE
if (
isset($order['replace_request'])
&& $order['replace_request'] == 1
&& !empty($order['replace_status'])
&& $order['replace_status'] != 'none'
) {

    $steps = [
        "Delivered",
        "Replacement Approved",
        "Pickup Scheduled",
        "Picked Up",
        "Replacement Shipped",
        "Delivered"
    ];

}
else {

    // NORMAL FLOW
    $steps = ["Placed", "Shipped", "Out for Delivery", "Delivered"];
}
$dates = [

    // NORMAL
    "Placed" => $order['created_at'],
    "Shipped" => $order['shipped_at'],
    "Out for Delivery" => $order['out_for_delivery_at'],
    "Delivered" => $order['delivered_at'],

    // 🔁 REPLACEMENT
    "Replacement Approved" => $order['replace_approved_at'] ?? '',
    "Pickup Scheduled" => $order['pickup_scheduled_at'] ?? '',
    "Picked Up" => $order['picked_up_at'] ?? '',
    "Replacement Shipped" => $order['shipped_at'], // reuse or create new column
];

$currentIndex = array_search($currentStatus, $steps);
if ($currentIndex === false)
    $currentIndex = 0;
?>

<!-- POPUP -->
<div id="trackingModal" class="modal">
<div class="modal-content">

<span class="close-btn" onclick="closeTracking()">&times;</span>

<h3>📦 Order Tracking</h3>

<?php if ($status != "delivered"): ?>
<p>Expected Delivery: <strong><?php echo $expectedDate; ?></strong></p>
<?php
else: ?>
<p style="color:green;">✔ Delivered</p>
<?php
endif; ?>

<div class="tracking-box">

<?php foreach ($steps as $i => $step):


    
$active = $i <= $currentIndex;
?>

<div class="step">
<strong><?php echo $active ? "✔ " : "○ "; ?><?php echo $step; ?></strong>

<?php if (!empty($dates[$step])): ?>
<small><?php echo date("d M Y, h:i A", strtotime($dates[$step])); ?></small>
<?php
    endif; ?>

</div>

<?php
endforeach; ?>

</div>

</div>
</div>

<div class="price-box">

<p>Subtotal: ₹<?php echo number_format($subtotal, 2); ?></p>

<p>
Shipping: 
<?php if ($shipping_cost == 0): ?>
    <span style="color:green;font-weight:bold;">Free Shipping</span>
<?php
else: ?>
    ₹<?php echo number_format($shipping_cost, 2); ?>
<?php
endif; ?>
</p>

<p>Tax (3%): ₹<?php echo number_format($tax_amount, 2); ?></p>

<hr>

<p class="grand-total">
Grand Total: ₹<?php echo number_format($total, 2); ?>
</p>

</div>

<div class="btn-group">
<?php
$deliveryDate = strtotime($order['delivered_at'] ?? $order['created_at']);
$daysPassed = floor((time() - $deliveryDate) / (60 * 60 * 24));
?>
<?php if ($daysPassed > 31): ?>
<p style="color:red;margin-top:10px;">
❌ Replacement window closed (31 days passed)
</p>
<?php
endif; ?>
<div class="btn-group">

    <!-- LEFT SIDE (REPLACE AREA) -->
    <div class="left-actions">

        <?php
if ($status == "placed") {
    echo "<a href='cancel.php?id=" . $order_id . "' class='btn cancel'>Cancel Order</a>";
}

if (
strpos(strtolower($status), "delivered") !== false
&& (
empty($order['replace_status'])
|| $order['replace_status'] == 'none'
)
&& $daysPassed <= 31
&& (empty($order['replacement_for']) || $order['replacement_for'] == 0)
) {
?>

        <button id="replaceBtn" onclick="showReplaceForm()" class="btn return">
            Replace Product
        </button>

        <!-- FORM -->
        <div id="replaceFormBox" class="replace-box">
            <form method="POST" action="replace.php">

                <input type="hidden" name="id" value="<?php echo $order_id; ?>">

                <select name="reason" required>
                    <option value="">Choose reason</option>
                    <option>Damaged Product</option>
                    <option>Wrong Item Received</option>
                    <option>Size Issue</option>
                    <option>Quality Not Good</option>
                    <option>Other</option>
                </select>

                
                <button type="submit" class="btn submit-btn">Submit</button>

            </form>
        </div>

        <?php
}?>

    </div>


    <!-- RIGHT SIDE (ALWAYS FIXED) -->
    <div class="right-actions">
        <a href="invoice.php?id=<?php echo $order_id; ?>" class="btn dark">Invoice</a>
        <a href="index1.php" class="btn">Continue Shopping</a>
    </div>

</div>
</main>

<script>
function openTracking(){document.getElementById("trackingModal").style.display="block";}
function closeTracking(){document.getElementById("trackingModal").style.display="none";}
window.onclick=function(e){
let m=document.getElementById("trackingModal");
if(e.target==m){m.style.display="none";}
}

function showReplaceForm(){
    document.getElementById("replaceFormBox").style.display = "block";
    document.getElementById("replaceBtn").style.display = "none";
}
</script>

</body>
</html>

