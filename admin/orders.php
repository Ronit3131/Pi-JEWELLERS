<?php
require_once('admin_auth.php');
include("../includes/db.php");
include("../includes/pricing.php");

/* PROTECT ADMIN */
if(!isset($_SESSION['admin_email'])){
    header("Location: login.php");
    exit();
}

/* DELETE ORDER */
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    mysqli_query($conn,"DELETE FROM order_items WHERE order_id=$id");
    mysqli_query($conn,"DELETE FROM orders WHERE id=$id");
    header("Location: orders.php");
    exit();
}
/* DELETE ALL ORDERS */
if(isset($_GET['delete_all'])){
    mysqli_query($conn,"DELETE FROM order_items");
    mysqli_query($conn,"DELETE FROM orders");
    header("Location: orders.php");
    exit();
}
/* ================= SEARCH + FILTER ================= */
$where = [];

if(!empty($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $where[] = "(name LIKE '%$search%' 
    OR phone LIKE '%$search%' 
    OR id IN (
        SELECT order_id FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE p.name LIKE '%$search%' 
        OR p.category LIKE '%$search%'
    ))";
}

if(!empty($_GET['status'])){
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $where[] = "payment_status='$status'";
}

if(!empty($_GET['category'])){
    $cat = mysqli_real_escape_string($conn, $_GET['category']);

    $where[] = "id IN (
        SELECT order_id FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE p.category='$cat'
    )";
}

$whereSQL = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

/* FETCH ORDERS */
$sql = "SELECT * FROM orders $whereSQL ORDER BY created_at DESC";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Manage Orders</title>

<!-- BACK BUTTON -->
<a href="admindashboard.php" 
style="display:inline-block;margin-bottom:15px;padding:8px 14px;background:#9A0162;color:white;text-decoration:none;border-radius:6px;"
onmouseover="this.style.background='#7a014f'"
onmouseout="this.style.background='#9A0162'">
← Back to Dashboard
</a>

<style>
body{font-family:Arial;background:#f4f6f9;padding:20px;}

.search-box{margin-bottom:15px;}
.search-box input,.search-box select{padding:6px;margin-right:5px;}

table{width:100%;border-collapse:collapse;background:white;margin-top:10px;}
table th,table td{padding:10px;border:1px solid #ddd;}
table th{background:#9A0162;color:white;}


/* STATUS COLORS */
.status-placed{
    color:#6c757d;
}

.status-shipped{
    color:#ff9800;
}

.status-out{
    color:#6f42c1;
}

.status-delivered{
    color:#28a745;
    font-weight:bold;
}

.status-cancelled{
    color:#dc3545;
    font-weight:bold;
}

.product-box{display:flex;align-items:center;margin-bottom:8px;}
.product-box img{width:50px;height:50px;object-fit:cover;margin-right:10px;border-radius:4px;}
/* SIMPLE BUTTON STYLE */
.action-link{
    display:inline-block;
    padding:5px 10px;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
    margin:3px 4px; /* 👈 spacing added */
    border:1px solid #ccc;
}

/* DELETE BUTTON */
.delete-btn{
    background:#dc3545;
    color:#fff;
    border:none;
}

.delete-btn:hover{
    background:#b02a37;
}
   /* BASE (same as yours) */
.action-link{
    padding:4px 8px;
    border:1px solid #ccc;
    border-radius:4px;
    text-decoration:none;
    font-size:12px;
    margin:5px;
}

/* DEFAULT */
.action-link{
    color:#333;
    background:#f9f9f9;
}

/* VERIFY (blue) */
.verify{
    color:#0d6efd;
    border-color:#0d6efd;
}
.verify:hover{
    background:#e7f1ff;
}

/* SHIP (orange) */
.ship{
    color:#ff9800;
    border-color:#ff9800;
}
.ship:hover{
    background:#fff3e0;
}

/* OUT FOR DELIVERY (purple) */
.out{
    color:#6f42c1;
    border-color:#6f42c1;
}
.out:hover{
    background:#f3ecff;
}

/* DELIVERED (green) */
.delivered{
    color:#28a745;
    border-color:#28a745;
}
.delivered:hover{
    background:#e9f7ef;
}

/* DELETE (red) */
.delete-btn{
    color:white;
    background:red;
    border:none;
}
.delete-btn:hover{
    background:darkred;
}
</style>

</head>

<body>

<h2>Manage Orders</h2>

<!-- SEARCH + FILTER -->
<form method="GET" class="search-box">

<input type="text" name="search" placeholder="Search name, product"
value="<?php echo $_GET['search'] ?? ''; ?>">

<select name="category">
<option value="">All Category</option>
<option value="gold">Gold</option>
<option value="diamond">Diamond</option>
<option value="platinum">Platinum</option>
</select>

<select name="status">
<option value="">All Status</option>
<option value="paid">Paid</option>
<option value="awaiting_verification">Pending</option>
<option value="delivered">Delivered</option>
</select>

<button type="submit" style="padding:6px 10px;background:#9A0162;color:white;border:none;">
Search
</button>

</form>
<!-- delete all -->
 <a href="orders.php?delete_all=1" 
style="padding:8px 15px;background:red;color:#fff;text-decoration:none;border-radius:6px;margin-top:10px;"
onclick="return confirm('Delete ALL orders? This cannot be undone!')">
🗑 Delete All Orders
</a>
<br>
<table>

<tr>
<th>Order ID</th>
<th>Customer</th>
<th>Products</th>
<th>Total</th>
<th>Payment</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php if($result && mysqli_num_rows($result) > 0): ?>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td>
    #<?php echo $row['id']; ?>
    <?php if(!empty($row['replacement_for']) && $row['replacement_for'] > 0): ?>
        <br><span style="font-size:10px; background:#9A0162; color:#fff; padding:2px 5px; border-radius:3px;">Replacement</span>
    <?php endif; ?>
</td>

<td>
<b><?php echo htmlspecialchars($row['name']); ?></b><br>
<?php echo htmlspecialchars($row['email'] ?? 'No Email'); ?><br>
<?php echo htmlspecialchars($row['phone']); ?>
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
<b><?php echo htmlspecialchars($item['name']); ?></b><br>
Qty: <?php echo $qty; ?><br>
₹<?php echo number_format((float)$price,2); ?>
</div>

</div>

<?php endwhile; ?>

</td>

<td>₹<?php echo number_format($row['total'] ?? 0,2); ?></td>

<!-- PAYMENT + ORDER STATUS -->
<td>
<?php
// PAYMENT
if($row['payment_status']=="paid"){
    echo "<span class='status-paid'>Paid</span><br>";
}
elseif($row['payment_status']=="awaiting_verification"){
    echo "<span class='status-pending'>Pending</span><br>";
}
else{
    echo "COD<br>";
}

// ✅ ADD PAYMENT METHOD (NEW LINE - NO UI BREAK)
if(!empty($row['payment_method'])){
    echo "<small style='color:#555;'>".$row['payment_method']."</small><br>";
}

// ORDER STATUS (keep same)
$statusText = strtolower(trim($row['status']));

// map replacement approved → delivered
if(strpos($statusText, 'approved') !== false){
    $statusText = "delivered";
}

$class = "status-placed";

if($statusText == "shipped"){
    $class = "status-shipped";
}
elseif($statusText == "out for delivery"){
    $class = "status-out";
}
elseif($statusText == "delivered"){
    $class = "status-delivered";
}
elseif($statusText == "cancelled"){
    $class = "status-cancelled";
}
?>

<small class="<?php echo $class; ?>">
    <?php echo ucfirst($row['status']); ?>
</small>

</td>

<!-- STATUS + REPLACE -->
<td>
<?php echo $row['status']; ?>
<?php
// ✅ SHOW REASON ONLY WHEN REQUEST EXISTS
if(
    isset($row['replace_request']) 
    && $row['replace_request'] == 1 
    && !empty($row['replace_reason'])
){
    echo "<br><small style='color:#555;'>Reason: ".$row['replace_reason']."</small>";
}

// 🔁 REPLACEMENT FLOW
if(isset($row['replace_request']) && $row['replace_request'] == 1){

    // STEP 1: REQUESTED
    if($row['replace_status'] == 'requested'){
        echo "<br>
        <a href='approve_replace.php?id=".$row['id']."' class='action-link verify'>Approve</a> |
        <a href='reject_replace.php?id=".$row['id']."' class='action-link delete-btn'>Reject</a>";
    }

    // STEP 2: APPROVED
    elseif($row['replace_status'] == 'approved'){
        echo "<br>
        <a href='pickup_schedule.php?id=".$row['id']."' class='action-link ship'>Schedule Pickup</a>";
    }

    // STEP 3: PICKUP SCHEDULED
    elseif($row['replace_status'] == 'pickup_scheduled'){
        echo "<br>
        <a href='pickup_done.php?id=".$row['id']."' class='action-link out'>Pickup Done</a>";
    }

    // STEP 4: COMPLETED
    elseif($row['replace_status'] == 'completed'){
        echo "<br><span class='action-link delivered'>✔ Replacement Completed</span>";
    }
}
?>
<br>


</td>

<td>
<?php echo isset($row['created_at']) ? date("d M Y, h:i A", strtotime($row['created_at'])) : "-"; ?>
</td>
<!-- actions -->
<td>

<div style="display:flex; flex-wrap:wrap; gap:5px;">

<a href="edit_order.php?id=<?php echo $row['id']; ?>" class="action-link verify">Edit</a>

<a href="verify_payment.php?id=<?php echo $row['id']; ?>" class="action-link verify">Verify</a>

<?php
$status = strtolower(trim($row['status']));

if($status == "placed"){
    echo "<a class='action-link ship' href='update_status.php?id=".$row['id']."&status=Shipped'>Ship</a>";
}
elseif($status == "shipped"){
    echo "<a class='action-link out' href='update_status.php?id=".$row['id']."&status=Out for Delivery'>Out</a>";
}
elseif($status == "out for delivery"){
    echo "<a class='action-link delivered' href='update_status.php?id=".$row['id']."&status=Delivered'>Done</a>";
}
?>

<a href="orders.php?delete_id=<?php echo $row['id']; ?>" 
class="action-link delete-btn"
onclick="return confirm('Delete this order?')">
Delete
</a>

</div>

</td>
</tr>

<?php endwhile; ?>

<?php else: ?>

<tr><td colspan="8">No Orders Found</td></tr>

<?php endif; ?>

</table><br>
<a href="orders_pdf.php" target="_blank" 
style="padding:8px 15px;background:#28a745;color:#fff;text-decoration:none;border-radius:6px;">
📄 Download Orders PDF
</a>
</body>
</html>