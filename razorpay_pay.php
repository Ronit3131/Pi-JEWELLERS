<?php
require("includes/user_auth.php");
include("includes/db.php");
include("includes/razorpay_config.php");

$order_id = intval($_GET['order_id'] ?? 0);
if ($order_id <= 0)
    die("Invalid Order ID");

// Fetch order
$res = mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id AND user_id={$_SESSION['user_id']}");
if (mysqli_num_rows($res) == 0)
    die("Order not found or unauthorized");
$order = mysqli_fetch_assoc($res);

if ($order['payment_status'] == 'paid') {
    header("Location: order_success.php?order_id=$order_id");
    exit();
}

$amount_in_paise = round($order['total'] * 100);

// Bypass Razorpay's 5 Lakh Test Limit automatically
if (strpos($razorpay_key_id, "rzp_test_") !== false && $amount_in_paise > 50000000) {
    // If using a test key and the cart is over ₹5,00,000, Razorpay will block the checkout modal.
    // We temporarily force the API amount to ₹1 just so you can test the checkout flow!
    $amount_in_paise = 100;

    // If an order ID was already generated with the broken massive price, we must wipe it to generate a fresh one
    if (!empty($order['razorpay_order_id'])) {
        mysqli_query($conn, "UPDATE orders SET razorpay_order_id=NULL WHERE id=$order_id");
        $order['razorpay_order_id'] = '';
    }
}

// Create Razorpay Order if not already created
if (empty($order['razorpay_order_id'])) {

    // Safety check for dummy keys
    if (strpos($razorpay_key_id, "YOUR_KEY") !== false) {
        die("<h3>Razorpay Keys Missing!</h3><p>The Developer has set up the architecture. Please replace the dummy keys in <b>includes/razorpay_config.php</b> with your real Razorpay API keys to process real payments!</p>");
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/orders');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        "amount" => $amount_in_paise,
        "currency" => "INR",
        "receipt" => "rcptid_" . $order_id
    ]));
    curl_setopt($ch, CURLOPT_USERPWD, $razorpay_key_id . ':' . $razorpay_key_secret);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

    $result = curl_exec($ch);
    $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if (curl_errno($ch))
        die('CURL Error:' . curl_error($ch));
    curl_close($ch);

    $response = json_decode($result, true);

    if (isset($response['id'])) {
        $rzp_order_id = $response['id'];
        mysqli_query($conn, "UPDATE orders SET razorpay_order_id='$rzp_order_id' WHERE id=$order_id");
        $order['razorpay_order_id'] = $rzp_order_id;
    }
    else {
        die("Razorpay Order Creation Failed: " . print_r($response, true));
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Complete Payment</title>
    <link rel="stylesheet" href="css/navbar.css">
    <!-- <link rel="stylesheet" href="css/footer.css"> -->
    <style>
        body { font-family: Arial; background:#f4f4f4; text-align: center; }
        .pay-box { background: white; max-width: 500px; margin: 100px auto; padding: 40px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .pay-btn { background: #9A0162; color: white; border: none; padding: 15px 30px; font-size: 18px; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>
<?php include("includes/navbar.php"); ?>
<div class="pay-box">
    <h2>Complete Your Payment</h2>
    <p>Order Total: ₹<?php echo number_format($order['total'], 2); ?></p>
    
    <button id="rzp-button1" class="pay-btn">Pay with Razorpay</button>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    "key": "<?php echo $razorpay_key_id; ?>",
    "amount": "<?php echo $amount_in_paise; ?>",
    "currency": "INR",
    "name": "Pi Jewellers",
    "description": "Order #<?php echo $order_id; ?>",
    "image": "img/logo5.png",
    "order_id": "<?php echo $order['razorpay_order_id']; ?>",
    "handler": function (response){
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = 'razorpay_verify.php';
        
        var input1 = document.createElement('input');
        input1.type = 'hidden';
        input1.name = 'razorpay_payment_id';
        input1.value = response.razorpay_payment_id;
        form.appendChild(input1);
        
        var input2 = document.createElement('input');
        input2.type = 'hidden';
        input2.name = 'razorpay_order_id';
        input2.value = response.razorpay_order_id;
        form.appendChild(input2);
        
        var input3 = document.createElement('input');
        input3.type = 'hidden';
        input3.name = 'razorpay_signature';
        input3.value = response.razorpay_signature;
        form.appendChild(input3);
        
        var input4 = document.createElement('input');
        input4.type = 'hidden';
        input4.name = 'order_id';
        input4.value = '<?php echo $order_id; ?>';
        form.appendChild(input4);
        
        document.body.appendChild(form);
        form.submit();
    },
    "prefill": {
        "name": "<?php echo addslashes($order['name']); ?>",
        "email": "<?php echo addslashes($order['email']); ?>",
        "contact": "<?php echo addslashes($order['phone']); ?>"
    },
    "theme": {
        "color": "#9A0162"
    }
};
var rzp1 = new Razorpay(options);
rzp1.on('payment.failed', function (response){
        alert("Payment Failed. Reason: " + response.error.description);
});
document.getElementById('rzp-button1').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}

// Auto open
setTimeout(function(){ rzp1.open(); }, 500);
</script>

<?php include("includes/footer.html"); ?>
</body>
</html>
