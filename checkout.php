<?php
session_start();
include("includes/db.php");

// require login
if (!isset($_SESSION['user_email'])) {
    header("Location: signin1.php");
    exit();
}

// get user id
$user_email = $_SESSION['user_email'];
$stmt = $conn->prepare("SELECT id, email FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) { header("Location: signin1.php"); exit(); }
$user = $res->fetch_assoc();
$user_id = (int)$user['id'];
$stmt->close();

// fetch cart items
$sql = "SELECT cart.product_id, cart.quantity, p.name, p.price, p.price_per_carat, p.carat AS diamond_carat, p.karat, p.grams, p.purity, p.category
        FROM cart JOIN products p ON cart.product_id = p.id WHERE cart.user_id = ?";
$st = $conn->prepare($sql);
$st->bind_param("i", $user_id);
$st->execute();
$cartRes = $st->get_result();

$items = [];
$subtotal = 0.0;
while ($r = $cartRes->fetch_assoc()) {
    if ($r['category'] === 'diamond' && $r['price_per_carat'] !== null && $r['price_per_carat'] !== '') {
        $unit = (float)$r['diamond_carat'] * (float)$r['price_per_carat'];
    } else {
        $unit = (float)$r['price'];
    }
    $qty = (int)$r['quantity'];
    $sub = $unit * $qty;
    $subtotal += $sub;
    $r['_unit'] = $unit;
    $r['_sub'] = $sub;
    $items[] = $r;
}
$st->close();

// shipping / tax
$shipping_cost = 0.00;   // change if you charge shipping
$tax_percent = 0.00;     // e.g. set 3 for 3% GST if applicable
$tax = round($subtotal * ($tax_percent/100), 2);
$total = round($subtotal + $shipping_cost + $tax, 2);

// helper: safe echo
function esc($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Checkout — Pi Jewellers</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="css/checkout.css">
</head>
<body>
<?php include("includes/navbar.php"); ?>

<main class="checkout-wrap">
  <div class="card">
    <h2>Checkout</h2>
    <p class="meta">Review your order and enter shipping & payment details.</p>

    <?php if (empty($items)): ?>
      <p>Your cart is empty. <a class="inline-link" href="index1.php">Shop now</a></p>
    <?php else: ?>
      <div class="grid">
        <!-- left: form -->
        <div>
          <form method="POST" action="create_order.php" enctype="multipart/form-data" id="checkoutForm" novalidate>
            <input type="hidden" name="total" value="<?php echo number_format($total,2,'.',''); ?>">

            <div class="form-row">
              <label for="name">Name</label>
              <input id="name" name="name" type="text" required>
            </div>

            <div class="form-row">
              <label for="phone">Phone</label>
              <input id="phone" name="phone" type="text" required>
            </div>

            <div class="form-row">
              <label for="email">Email</label>
              <input id="email" name="email" type="email" required value="<?php echo esc($user['email']); ?>">
            </div>

            <div class="form-row">
              <label for="shipping_address">Shipping address</label>
              <textarea id="shipping_address" name="shipping_address" rows="3"></textarea>
            </div>

            <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
              <div>
                <label for="city">City</label>
                <input id="city" name="city" type="text">
              </div>
              <div>
                <label for="state">State</label>
                <input id="state" name="state" type="text">
              </div>
            </div>

            <div class="form-row" style="display:grid;grid-template-columns:1fr 160px;gap:10px;align-items:end;">
              <div>
                <label for="pincode">Pincode</label>
                <input id="pincode" name="pincode" type="text">
              </div>
              <div>
                <label>Payment method</label>
                <div class="pay-methods">
                  <label><input type="radio" name="payment_method" value="NETBANK" required> Net banking / Bank transfer</label>
                  <label><input type="radio" name="payment_method" value="COD" required checked> Cash on delivery (COD)</label>
                </div>
              </div>
            </div>

            <div style="margin-top:18px;">
              <button type="submit" name="place_order" class="btn">Place order — ₹<?php echo number_format($total,2); ?></button>
            </div>
          </form>

          <p class="hint">We re-calculate totals server-side for security. After placing the order you can confirm netbank transfers by uploading payment screenshot on the order page.</p>
        </div>

        <!-- right: order summary -->
        <aside class="summary" aria-labelledby="summaryTitle">
          <h4 id="summaryTitle">Order summary</h4>
          <ul>
            <?php foreach($items as $it): ?>
              <li>
                <span><?php echo esc($it['name']); ?> <small style="font-weight:500;color:var(--muted);">× <?php echo (int)$it['quantity']; ?></small></span>
                <span>₹<?php echo number_format($it['_sub'],2); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>

          <div class="totals">
            <div style="display:flex;justify-content:space-between;margin-top:12px;">
              <div style="color:var(--muted); font-weight:600;">Subtotal</div>
              <div>₹<?php echo number_format($subtotal,2); ?></div>
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:6px;">
              <div style="color:var(--muted); font-weight:600;">Shipping</div>
              <div>₹<?php echo number_format($shipping_cost,2); ?></div>
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:6px;">
              <div style="color:var(--muted); font-weight:600;">Tax</div>
              <div>₹<?php echo number_format($tax,2); ?></div>
            </div>

            <div style="display:flex;justify-content:space-between;margin-top:12px;font-size:1.05rem;font-weight:800;">
              <div>Total</div>
              <div>₹<?php echo number_format($total,2); ?></div>
            </div>
          </div>

        </aside>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php include("includes/footer.html"); ?>

<!-- Optional small client validation -->
<script>
document.getElementById('checkoutForm')?.addEventListener('submit', function(e){
  // ensure a payment method is chosen
  const pm = document.querySelector('input[name="payment_method"]:checked');
  if(!pm){
    e.preventDefault();
    alert('Please choose a payment method.');
    return false;
  }
  // basic phone check
  const phone = document.getElementById('phone').value.trim();
  if(phone.length < 6){
    e.preventDefault();
    alert('Please enter a valid phone number.');
    return false;
  }
});
</script>
</body>
</html>
