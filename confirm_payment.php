<?php
session_start();
include("includes/db.php");

// Require login
if (!isset($_SESSION['user_email'])) {
    header("Location: signin1.php");
    exit();
}

// If the page is opened normally (GET request)
if (!isset($_POST['confirm_payment'])) {

    $order_id = intval($_GET['order_id'] ?? 0);
    if (!$order_id) { echo "Invalid request"; exit(); }
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Confirm Payment</title>
<link rel="stylesheet" href="css/confirm_payment.css">
</head>
<body>

<?php include("includes/navbar.php"); ?>

<main class="confirm-wrap">
    <div class="card">
        <h3>Confirm payment for Order #<?php echo $order_id; ?></h3>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

            <label class="label">Transaction / Reference ID</label>
            <input name="txn_id" type="text" placeholder="Enter your bank/UPI reference ID">

            <label class="label">Upload receipt (image or PDF)</label>
            <input name="receipt" type="file" accept="image/*,application/pdf">

            <div style="margin-top:18px;">
                <button type="submit" name="confirm_payment" class="btn">Submit Payment Proof</button>
                <a href="order_success.php?order_id=<?php echo $order_id; ?>" class="link-btn" style="margin-left:10px;">Back to Order</a>
            </div>
        </form>

        <p class="helper">Uploading a clear screenshot helps us verify your payment faster.</p>
    </div>
</main>

<?php include("includes/footer.html"); ?>

</body>
</html>
<?php
exit();
}

// ------------------------------
// HANDLE PAYMENT CONFIRMATION
// ------------------------------

$order_id = intval($_POST['order_id']);
$txn = trim($_POST['txn_id'] ?? '');

$receipt_path = null;

// Process uploaded receipt
if (isset($_FILES['receipt']) && $_FILES['receipt']['name'] != '') {
    $name = basename($_FILES['receipt']['name']);
    $tmp = $_FILES['receipt']['tmp_name'];

    $upload_dir = __DIR__ . "/uploads/receipts/";
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    $safe_name = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/','_', $name);
    $target = $upload_dir . $safe_name;

    if (move_uploaded_file($tmp, $target)) {
        $receipt_path = "uploads/receipts/" . $safe_name;
    }
}

$ref = mysqli_real_escape_string($conn, $txn . ($receipt_path ? " (receipt uploaded)" : ''));

// Update order payment details
mysqli_query($conn, "UPDATE orders 
                     SET payment_reference = CONCAT(IFNULL(payment_reference,''), ' | ', '$ref'),
                         payment_status='awaiting_verification'
                     WHERE id = $order_id");

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Payment Submitted</title>
<link rel="stylesheet" href="css/confirm_payment.css">
</head>
<body>

<?php include("includes/navbar.php"); ?>

<main class="confirm-wrap">
    <div class="card">
        <h3>Thank You!</h3>

        <div class="notice">
            Your payment details have been submitted.<br>
            Our team will verify and update the order status shortly.
        </div>

        <a href="order_success.php?order_id=<?php echo $order_id; ?>" class="btn" style="margin-top:15px;">
            Back to Order
        </a>
    </div>
</main>

<?php include("includes/footer.html"); ?>

</body>
</html>
