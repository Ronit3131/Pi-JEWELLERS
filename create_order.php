<?php
session_start();
include("includes/db.php");
if (!isset($_SESSION['user_email'])) { header("Location: signin1.php"); exit(); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['place_order'])) { header("Location: checkout.php"); exit(); }

$user_email = $_SESSION['user_email'];
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s",$user_email);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
$user_id = (int)$r['id'];
$stmt->close();

// read inputs
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$shipping_address = trim($_POST['shipping_address'] ?? '');
$city = trim($_POST['city'] ?? '');
$state = trim($_POST['state'] ?? '');
$pincode = trim($_POST['pincode'] ?? '');
$payment_method = $_POST['payment_method'] ?? 'COD';
$total_from_form = (float)($_POST['total'] ?? 0.0);

// re-calc server-side
$sql = "SELECT cart.product_id, cart.quantity, p.name, p.price, p.price_per_carat, p.carat AS diamond_carat, p.karat, p.grams, p.purity, p.category
        FROM cart JOIN products p ON cart.product_id = p.id WHERE cart.user_id = ?";
$st = $conn->prepare($sql);
$st->bind_param("i", $user_id);
$st->execute();
$cartRes = $st->get_result();

$items = [];
$subtotal = 0.0;
while ($row = $cartRes->fetch_assoc()) {
    if ($row['category'] === 'diamond' && $row['price_per_carat'] !== null && $row['price_per_carat'] !== '') {
        $unit = (float)$row['diamond_carat'] * (float)$row['price_per_carat'];
    } else {
        $unit = (float)$row['price'];
    }
    $qty = (int)$row['quantity'];
    $sub = $unit * $qty;
    $subtotal += $sub;
    $row['_unit'] = $unit;
    $row['_sub'] = $sub;
    $items[] = $row;
}
$st->close();

$shipping_cost = 0.00;
$tax_percent = 0.00;
$tax = round($subtotal * ($tax_percent/100), 2);
$total = round($subtotal + $shipping_cost + $tax, 2);

// override posted total if mismatch
if (abs($total - $total_from_form) > 1) { $total_from_form = $total; }

// insert order
$name_db = mysqli_real_escape_string($conn,$name);
$email_db = mysqli_real_escape_string($conn,$email);
$phone_db = mysqli_real_escape_string($conn,$phone);
$ship_db = mysqli_real_escape_string($conn,$shipping_address);
$city_db = mysqli_real_escape_string($conn,$city);
$state_db = mysqli_real_escape_string($conn,$state);
$pincode_db = mysqli_real_escape_string($conn,$pincode);
$payment_method_db = mysqli_real_escape_string($conn,$payment_method);

$sql = "INSERT INTO orders (user_id, name, email, phone, shipping_address, city, state, pincode, shipping_method, shipping_cost, tax_amount, subtotal, total, payment_method, payment_status)
        VALUES ($user_id, '$name_db', '$email_db', '$phone_db', '$ship_db', '$city_db', '$state_db', '$pincode_db', 'Standard', $shipping_cost, $tax, $subtotal, $total, '$payment_method_db', 'pending')";

if (!mysqli_query($conn, $sql)) { die("DB error: " . mysqli_error($conn)); }
$order_id = mysqli_insert_id($conn);

// insert order items
foreach ($items as $it) {
    $pid = (int)$it['product_id'];
    $pname = mysqli_real_escape_string($conn, $it['name']);
    $uprice = number_format((float)$it['_unit'], 2, '.', '');
    $qty = (int)$it['quantity'];
    $sub = number_format((float)$it['_sub'], 2, '.', '');
    $meta = '';
    $q2 = "INSERT INTO order_items (order_id, product_id, name, unit_price, quantity, subtotal, metadata) VALUES ($order_id, $pid, '$pname', $uprice, $qty, $sub, '$meta')";
    mysqli_query($conn, $q2);
}

// Option: clear cart now (we clear for COD/Netbank/QR because we expect manual verify)
// If you want to clear only after payment, remove the next line
mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");

// Handle payment methods
if ($payment_method === 'COD') {
    header("Location: order_success.php?order_id=$order_id&method=COD");
    exit();
}

if ($payment_method === 'NETBANK') {
    header("Location: order_success.php?order_id=$order_id&method=NETBANK");
    exit();
}

if ($payment_method === 'UPI_QR') {
   
    $upi_id = 'ronitpatel3118@okaxis';       
    $payee_name = 'Ronit Patel';   
    
    $amount = number_format($total, 2, '.', '');
    $txnid = 'ORDER' . $order_id . '_' . time();
    $note = urlencode("Order#$order_id");
    $upi_link = "upi://pay?pa=" . rawurlencode($upi_id) . "&pn=" . rawurlencode($payee_name) . "&am=" . $amount . "&tn={$note}&tr=" . rawurlencode($txnid);

    $qr_text = urlencode($upi_link);
    $qr_size = '300x300';
    $qr_url = "https://chart.googleapis.com/chart?chs={$qr_size}&cht=qr&chl={$qr_text}&choe=UTF-8";

    mysqli_query($conn, "UPDATE orders SET qr_pay_url = '".mysqli_real_escape_string($conn, $qr_url)."', payment_reference = '".mysqli_real_escape_string($conn, $txnid)."' WHERE id = $order_id");

    header("Location: order_success.php?order_id=$order_id&method=UPI_QR");
    exit();
}
?>
