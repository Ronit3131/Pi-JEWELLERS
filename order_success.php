<?php
session_start();
include("includes/db.php");

// require logged-in user
if (!isset($_SESSION['user_email'])) {
    header("Location: signin1.php");
    exit();
}

$order_id = intval($_GET['order_id'] ?? 0);
$method = $_GET['method'] ?? '';

if (!$order_id) {
    echo "Invalid order.";
    exit();
}

// fetch order
$res = mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id LIMIT 1");
if (!$res || mysqli_num_rows($res) === 0) {
    echo "Order not found";
    exit();
}
$order = mysqli_fetch_assoc($res);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Order #<?php echo htmlspecialchars($order_id); ?></title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0; }
main { max-width:800px; margin:30px auto; background:#fff; padding:20px; border-radius:10px; }
.btn { display:inline-block; padding:10px 15px; background:#9A0162; color:#fff; text-decoration:none; border-radius:8px; margin-top:15px; }
.info { background:#f8f9fb; padding:12px; border-radius:6px; border:1px solid #eef2f7; }
/* Order success page — Pi Jewellers style */
:root{
  --brand:#9A0162;
  --brand-dark:#7a014f;
  --accent:#007bff;
  --bg:#f4f6f8;
  --card:#ffffff;
  --muted:#6b7280;
  --radius:10px;
  --shadow: 0 6px 20px rgba(16,24,40,0.06);
}

/* page reset */
*{box-sizing:border-box}
html,body{height:100%}
body{
  margin:0;
  font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  background:var(--bg);
  color:#111827;
  -webkit-font-smoothing:antialiased;
  -moz-osx-font-smoothing:grayscale;
  line-height:1.45;
}

/* wrapper */
main{
  max-width:980px;
  margin:34px auto;
  background:var(--card);
  border-radius:var(--radius);
  padding:28px;
  box-shadow:var(--shadow);
  border: 1px solid rgba(15,23,42,0.03);
}

/* header */
h2{
  margin:0 0 8px 0;
  font-size:1.6rem;
  color:#0f1724;
  letter-spacing:0.2px;
}
.meta{
  color:var(--muted);
  margin:6px 0 18px 0;
  font-size:0.98rem;
}

/* Info card */
.info, .warning {
  padding:14px 16px;
  border-radius:8px;
  margin:12px 0;
  font-size:0.98rem;
}
.info{
  background: #fbfdff;
  border:1px solid #eef5fb;
  color:#0f1724;
}
.warning{
  background:#fff6f6;
  border:1px solid #f6d0cc;
  color:#7a1a12;
}

/* Bank details box */
.bank-box{
  display:block;
  padding:14px;
  border-radius:8px;
  background:linear-gradient(180deg,#ffffff,#fbfbfd);
  border:1px solid rgba(15,23,42,0.03);
  margin-bottom:12px;
  color:#111827;
  font-weight:500;
}

/* Form elements */
form{ margin-top:8px }
label{
  display:block;
  font-weight:600;
  margin-top:10px;
  margin-bottom:6px;
  color:#111827;
  font-size:0.95rem;
}
input[type="text"],
input[type="email"],
input[type="tel"],
input[type="number"],
textarea,
input[type="file"]{
  width:100%;
  padding:10px 12px;
  border-radius:8px;
  border:1px solid #e6e9ee;
  background:#fff;
  font-size:0.96rem;
  color:#0f1724;
  transition:box-shadow .12s ease, border-color .12s ease;
}
textarea{ min-height:90px; resize:vertical; }
input:focus, textarea:focus{
  outline:none;
  box-shadow:0 6px 18px rgba(154,1,98,0.06);
  border-color:var(--brand);
}

/* Buttons */
.btn {
  display:inline-block;
  padding:10px 14px;
  border-radius:10px;
  color:#fff;
  text-decoration:none;
  font-weight:700;
  letter-spacing:0.2px;
  border:none;
  cursor:pointer;
  font-size:1rem;
  transition:transform .06s ease, box-shadow .06s ease;
}
.btn:active{ transform:translateY(1px) }

.btn-primary{
  background:var(--brand);
  box-shadow: 0 6px 18px rgba(154,1,98,0.12);
}
.btn-primary:hover{ background:var(--brand-dark) }

.btn-ghost{
  background:transparent;
  color:var(--accent);
  border:1px solid rgba(0,123,255,0.08);
}

/* Continue/shopping link */
.inline-link{
  color:var(--brand);
  font-weight:600;
  text-decoration:none;
}

/* responsive grid for two-column areas */
.grid-2{
  display:grid;
  grid-template-columns: 320px 1fr;
  gap:22px;
  align-items:start;
}
@media (max-width:820px){
  .grid-2{ grid-template-columns: 1fr; }
  .qr-img{ width:220px; height:220px; margin:0 auto; display:block; }
}

/* QR image */
.qr-img{
  width:300px;
  height:300px;
  object-fit:contain;
  background:#fff;
  border-radius:8px;
  border:1px solid #eef2f7;
  padding:10px;
  display:block;
}

/* small helper text */
.hint{
  color:var(--muted);
  font-size:0.92rem;
  margin-top:8px;
}

/* footer small note */
.order-note{
  margin-top:18px;
  font-size:0.95rem;
  color:var(--muted);
}

/* table-like details */
.details-row{
  display:flex;
  gap:12px;
  flex-wrap:wrap;
  margin-top:10px;
}
.detail{
  background:#fafafa;
  border:1px solid #f1f3f5;
  padding:10px 12px;
  border-radius:8px;
  font-weight:600;
  color:#0f1724;
}

/* utility */
.mb-8{ margin-bottom:8px; }
.mt-10{ margin-top:10px; }
.center{ text-align:center; }

</style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<main>
    <h2>Order placed — #<?php echo htmlspecialchars($order_id); ?></h2>
    <p><strong>Amount:</strong> ₹<?php echo number_format($order['total'], 2); ?></p>

    <?php if ($method === 'COD'): ?>

        <h3>Cash on Delivery</h3>
        <p class="info">
            Your order has been placed with Cash on Delivery.<br>
            We will call you at <strong><?php echo htmlspecialchars($order['phone']); ?></strong> for confirmation.
        </p>

    <?php elseif ($method === 'NETBANK'): ?>

        <h3>Net Banking / Bank Transfer</h3>
        <p>Please transfer the exact amount to the bank details below:</p>

        <div class="info">
            <strong>Account Name:</strong> PI Jewellers<br>
            <strong>Account Number:</strong> 02440100022482<br>
            <strong>IFSC:</strong> BARB0KHERGA<br>
            <strong>Bank:</strong> Bank of Baroda
        </div>

        <h4 style="margin-top:20px;">Confirm Payment</h4>
        <form method="POST" action="confirm_payment.php" enctype="multipart/form-data">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

            <label>Transaction / Reference ID</label>
            <input type="text" name="txn_id" style="width:100%;padding:8px;margin:8px 0;border:1px solid #ddd;border-radius:6px;">

            <label>Upload Screenshot (optional)</label>
            <input type="file" name="receipt" accept="image/*,application/pdf" style="margin:8px 0;">

            <button type="submit" name="confirm_payment" class="btn">Submit for Verification</button>
        </form>

    <?php else: ?>

        <p>Invalid payment option selected.</p>

    <?php endif; ?>

    <br><br>
    <a href="index1.php">Continue Shopping</a>
</main>

<?php include("includes/footer.html"); ?>

</body>
</html>
