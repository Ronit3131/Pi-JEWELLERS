<?php
require(__DIR__ . "/includes/user_auth.php");

include("includes/db.php");
include("includes/pricing.php");

/* USER */
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'Guest';
$user_email = $_SESSION['email'] ?? 'guest@email.com';

/* FETCH CART */
$cartQ = mysqli_query($conn, "
SELECT cart.*, p.*
FROM cart
JOIN products p ON cart.product_id=p.id
WHERE cart.user_id=$user_id
");

$subtotal = 0;
$items = [];

/* ================= LIVE PRICE ================= */
while ($row = mysqli_fetch_assoc($cartQ)) {

    $price = 0;
    $diamond_rate = 0;

    if ($row['category'] == "gold") {
        $price = getGoldLivePrice($conn, $row['grams'], $row['karat']);
    }
    elseif ($row['category'] == "platinum") {
        $price = getPlatinumLivePrice($conn, $row['grams'], $row['purity']);
    }
    elseif ($row['category'] == "diamond") {

        $rateQ = $conn->prepare("
        SELECT price_per_carat FROM diamond_rates
        WHERE cut=? AND color=? AND clarity=? LIMIT 1
        ");

        $rateQ->bind_param("sss", $row['cut'], $row['color'], $row['clarity']);
        $rateQ->execute();
        $res = $rateQ->get_result();

        if ($res->num_rows > 0) {
            $diamond_rate = $res->fetch_assoc()['price_per_carat'];
        }

        $price = $row['carat'] * $diamond_rate;
    }

    $item_total = $price * $row['quantity'];
    $subtotal += $item_total;

    $items[] = [
        "product_id" => $row['product_id'],
        "name" => $row['name'],
        "price" => $price,
        "qty" => $row['quantity'],
        "subtotal" => $item_total,
        "image" => $row['image'],
        "diamond_rate" => $diamond_rate
    ];
}

/* ================= SHIPPING + TAX ================= */
$shipping_cost = ($subtotal >= 50000) ? 0 : 100;
$tax_amount = ($subtotal * 3) / 100; // 3% GST

$total = $subtotal + $shipping_cost + $tax_amount;

/* ================= SNAPSHOT ================= */
$gold_rate = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT rate_per_gram FROM metal_rates WHERE metal_type='gold' LIMIT 1
"))['rate_per_gram'] ?? 0;

$platinum_rate = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT rate_per_gram FROM metal_rates WHERE metal_type='platinum' LIMIT 1
"))['rate_per_gram'] ?? 0;


/* ================= PLACE ORDER ================= */
if (isset($_POST['place_order'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $method = $_POST['payment_method'];
    mysqli_query($conn, "
INSERT INTO orders 
(user_id,name,email,phone,billing_address,shipping_address,city,state,pincode,
shipping_cost,tax_amount,subtotal,total,payment_method,
payment_status,order_status,created_at,
gold_rate_snapshot,platinum_rate_snapshot)

VALUES (
$user_id,
'$user_name',
'$user_email',
'$phone',
'$address',
'$address',
'$city',
'$state',
'$pincode',
$shipping_cost,
$tax_amount,
$subtotal,
$total,
'$method',
'pending',
'pending',
NOW(),
$gold_rate,
$platinum_rate
)
");
    $order_id = mysqli_insert_id($conn);
    /* SAVE SNAPSHOT ITEMS */foreach ($items as $it) {
        mysqli_query($conn, "
INSERT INTO order_items 
(order_id,product_id,name,price,quantity,subtotal,diamond_rate_snapshot)
VALUES (
$order_id,
{$it['product_id']},
'{$it['name']}',
{$it['price']},
{$it['qty']},
{$it['subtotal']},
{$it['diamond_rate']}
)
");
    }
    
    // Construct Order Items Summary for Email
    $items_summary = "";
    foreach($items as $it) {
        $items_summary .= "<li>{$it['name']} x {$it['qty']} - ₹" . number_format($it['subtotal'], 2) . "</li>";
    }

    // Send Order Confirmation Email
    include_once("includes/mail_helper.php");
    $subject = "Order Placed! - Pi Jewellers";
    $body = "
        <h2>Order Received!</h2>
        <p>Dear $user_name, thank you for your order.</p>
        <h3>Order Items:</h3>
        <ul>$items_summary</ul>
        <p><strong>Total Amount:</strong> ₹" . number_format($total, 2) . "</p>
        <p>We will notify you once your order is confirmed and shipped.</p>
        <br>
        <p>Best Regards,<br>Pi Jewellers Team</p>
    ";
    send_pi_mail($user_email, $subject, $body);

    /* PAYMENT FLOW */if ($method == 'RAZORPAY') {
        header("Location: razorpay_pay.php?order_id=" . $order_id);
    }
    else {
        mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id");
        header("Location: order_success.php?order_id=" . $order_id);
    }
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Checkout</title>

<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/footer.css">

<style>
body { font-family: Arial; background:#f4f4f4; }
main { max-width:900px; margin:30px auto; background:#fff; padding:20px; border-radius:10px; }

.order-product{
display:flex;
gap:10px;
border-bottom:1px solid #eee;
padding:10px 0;
align-items:center;
}

.order-product img{
width:70px;
height:70px;
object-fit:cover;
border-radius:6px;
}
.price-qty {
    font-size: 13px;       /* SMALL size */
    color: #666;           /* soft text */
    font-weight: 500;
    letter-spacing: 0.5px;
}

/* Optional: make ₹ price slightly bold */
.price-qty strong {
    color: #000;
    font-weight: 600;
}
.checkout-btn {
    width: 100%;
    margin-top: 15px;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #9A0162;
    color: #fff;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}

.checkout-btn:hover {
    background: #7a014d;
}
input,select,textarea{
width:100%;
padding:10px;
margin:8px 0;
border-radius:6px;
border:1px solid #ddd;
}

.btn{
background:#9A0162;
color:#fff;
padding:10px 15px;
border:none;
border-radius:6px;
cursor:pointer;
}

.total{
font-size:18px;
font-weight:bold;
margin-top:15px;
}
</style>

</head>

<body>

<?php include("includes/navbar.php"); ?>

<main>

<center><h2>Checkout</h2></center>



<h3>Order Items</h3>

<?php foreach ($items as $it): ?>
<div class="order-product">
<img src="img/<?php echo $it['image']; ?>">
<div>
<strong><?php echo $it['name']; ?></strong><br>

<span class="price-qty">₹<?php echo number_format($it['price'], 2); ?> × <?php echo $it['qty']; ?>

<br>

<b>Total: ₹<?php echo number_format($it['subtotal'], 2); ?></b></span>
</div>
</div>
<?php
endforeach; ?>

<div class="total-box">
    <div class="row">
        <span>Subtotal</span>
        <span>₹<?php echo number_format($subtotal, 2); ?></span>
    </div>

    <div class="row">
        <span>Shipping</span>
        <span>₹<?php echo number_format($shipping_cost, 2); ?></span>
    </div>

    <div class="row">
        <span>Tax (3%)</span>
        <span>₹<?php echo number_format($tax_amount, 2); ?></span>
    </div>

    <div class="divider"></div>

    <div class="row total">
        <span>Total</span>
        <span>₹<?php echo number_format($total, 2); ?></span>
    </div>
</div>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" value="<?php echo htmlspecialchars($user_name); ?>" required>
<input type="text" name="phone" placeholder="Phone Number" required>
<input type="text" name="state" placeholder="State" required>
<input type="text" name="city" placeholder="City" required>
<input type="text" name="pincode" placeholder="Pincode" required>

<textarea name="address" placeholder="Full Address" required></textarea>

<select name="payment_method">
<option value="COD">Cash on Delivery</option>
<option value="RAZORPAY">Razorpay (Cards, UPI, NetBanking)</option>
<option value="UPI_QR">UPI QR</option>
</select>

<button class="btn" name="place_order">
Place Order
</button>

</form>

</main>

<?php include("includes/footer.html"); ?>

</body>
</html>