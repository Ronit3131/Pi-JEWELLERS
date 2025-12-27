<?php
session_start();
include("includes/db.php");

// Restrict access
if (!isset($_SESSION['user_email'])) {
    header("Location: signin1.php");
    exit();
}

// Helper: resolve image src robustly
function resolve_public_image_src($imageName) {
    $imageName = basename($imageName);
    if (!$imageName) return '/img/placeholder.jpg';

    $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/img/' . $imageName;
    if (file_exists($docRoot)) return '/img/' . rawurlencode($imageName);

    $upOne = __DIR__ . '/../img/' . $imageName;
    if (file_exists($upOne)) return '../img/' . rawurlencode($imageName);

    $local = __DIR__ . '/img/' . $imageName;
    if (file_exists($local)) return 'img/' . rawurlencode($imageName);

    return '/img/placeholder.jpg';
}

// Get logged-in user id
$user_email = $_SESSION['user_email'];

$userQuery = "SELECT id FROM users WHERE email = ?";
$stmt = $conn->prepare($userQuery);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    // user not found - force signout
    session_destroy();
    header("Location: signin1.php");
    exit();
}
$user = $res->fetch_assoc();
$user_id = (int)$user['id'];
$stmt->close();

// Add to cart (if product id passed via POST)
if (isset($_POST['product_id']) && !isset($_POST['update_qty']) && !isset($_POST['remove_item'])) {
    $product_id = intval($_POST['product_id']);

    // If product already in cart, increment quantity by 1 otherwise insert
    $checkStmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $checkStmt->bind_param("ii", $user_id, $product_id);
    $checkStmt->execute();
    $checkRes = $checkStmt->get_result();

    if ($checkRes->num_rows > 0) {
        $row = $checkRes->fetch_assoc();
        $cart_id = (int)$row['id'];
        $newQty = (int)$row['quantity'] + 1;
        $upd = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $upd->bind_param("iii", $newQty, $cart_id, $user_id);
        $upd->execute();
        $upd->close();
    } else {
        $ins = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $ins->bind_param("ii", $user_id, $product_id);
        $ins->execute();
        $ins->close();
    }
    $checkStmt->close();

    header("Location: cart.php");
    exit();
}

// Update quantity
if (isset($_POST['update_qty'])) {
    $cart_id = intval($_POST['cart_id']);
    $qty = max(1, intval($_POST['qty']));
    $upd = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    $upd->bind_param("iii", $qty, $cart_id, $user_id);
    $upd->execute();
    $upd->close();

    header("Location: cart.php");
    exit();
}

// Remove item
if (isset($_POST['remove_item'])) {
    $cart_id = intval($_POST['cart_id']);
    $del = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $del->bind_param("ii", $cart_id, $user_id);
    $del->execute();
    $del->close();

    header("Location: cart.php");
    exit();
}

// Fetch cart items with product details
$sql = "SELECT cart.id AS cart_id, cart.product_id, cart.quantity,
               p.name, p.price, p.price_per_carat, p.image, p.category,
               p.karat, p.grams, p.purity, p.carat AS diamond_carat,
               p.cut, p.color, p.clarity
        FROM cart
        JOIN products p ON cart.product_id = p.id
        WHERE cart.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Calculate total
$total = 0.0;
$rows = [];
while ($r = $result->fetch_assoc()) {
    // Determine unit price:
    // - If diamond and price_per_carat exists: unit_price = carat * price_per_carat
    // - Else use p.price as unit price (assumed to be product's unit price)
    $unit_price = 0.0;
    $category = $r['category'] ?? '';

    if ($category === 'diamond' && $r['price_per_carat'] !== null && $r['price_per_carat'] !== '') {
        $carat_val = (float)($r['diamond_carat'] ?? 0.0);
        $ppc = (float)$r['price_per_carat'];
        $unit_price = $carat_val * $ppc;
    } else {
        // fallback — use price column (could be per product)
        $unit_price = (float)($r['price'] ?? 0.0);
    }

    $quantity = (int)$r['quantity'];
    $subtotal = $unit_price * $quantity;
    $total += $subtotal;

    // store computed values for rendering
    $r['_unit_price'] = $unit_price;
    $r['_subtotal'] = $subtotal;
    $rows[] = $r;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Your Cart</title>
<link rel="stylesheet" href="css/cart.css">
<style>
/* small compatibility styles in case CSS missing */
.cart-container { max-width: 1100px; margin: 30px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow:0 2px 6px rgba(0,0,0,0.06); }
.cart-table { width: 100%; border-collapse: collapse; }
.cart-table th, .cart-table td { padding: 12px 10px; border-bottom: 1px solid #eee; text-align: left; vertical-align: middle; }
.product-thumb { width: 90px; height: 90px; object-fit: cover; border-radius: 4px; }
.qty-input { width: 72px; padding:6px; }
.btn { background:#9A0162; color:#fff; border:none; padding:8px 10px; border-radius:6px; cursor:pointer; }
.remove-btn { background:#c0392b; }
.total-row { text-align:right; font-size:1.25rem; font-weight:700; padding:16px 0; }
.checkoutbtn { display:inline-block; background:#9a0162; color:#fff; padding:12px 18px; border-radius:6px; text-decoration:none; font-size:1rem; }
.meta { font-size:0.92rem; color:#555; margin-top:6px; }
</style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<main>
    <div class="cart-container">
        <h2>Your Cart</h2>
        <!-- <a href="order_success.php">Your order </a> -->

        <?php if (empty($rows)): ?>
            <p>Your cart is empty.  <a href =index1.php>Continue Shopping</a></p>
        <?php else: ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Unit price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): 
                        $cart_id = (int)$row['cart_id'];
                        $name = htmlspecialchars($row['name'] ?? 'Unnamed', ENT_QUOTES, 'UTF-8');
                        $imgSrc = resolve_public_image_src($row['image'] ?? '');
                        $category = $row['category'] ?? '';
                        $unit_price = (float)$row['_unit_price'];
                        $qty = (int)$row['quantity'];
                        $subtotal = (float)$row['_subtotal'];
                    ?>
                    <tr>
                        <td style="width:45%;">
                            <div style="display:flex; gap:12px; align-items:center;">
                                <img src="<?php echo $imgSrc; ?>" alt="<?php echo $name; ?>" class="product-thumb">
                                <div>
                                    <div style="font-weight:700;"><?php echo $name; ?></div>

                                    <!-- Metadata -->
                                    <?php if ($category === 'gold'): 
                                        $karat = isset($row['karat']) ? (int)$row['karat'] : null;
                                        $grams = isset($row['grams']) ? (float)$row['grams'] : 0.0;
                                        $purityFrac = $karat ? ($karat / 24.0) : 1.0;
                                        $pureGrams = $grams * $purityFrac;
                                    ?>
                                        <div class="meta"><strong>Gold</strong> — <?php echo $karat ? $karat . 'K' : ''; ?> <?php echo number_format($grams,3); ?> g</div>
                                        <div class="meta">Pure gold: <?php echo number_format($pureGrams,3); ?> g</div>
                                    <?php elseif ($category === 'platinum'): 
                                        $purity = isset($row['purity']) ? (int)$row['purity'] : null;
                                        $grams = isset($row['grams']) ? (float)$row['grams'] : 0.0;
                                        $pureGrams = ($purity !== null) ? $grams * ($purity / 1000.0) : 0.0;
                                    ?>
                                        <div class="meta"><strong>Platinum</strong> — <?php echo $purity ? 'Pt ' . $purity : ''; ?> <?php echo number_format($grams,3); ?> g</div>
                                        <div class="meta">Pure platinum: <?php echo number_format($pureGrams,3); ?> g</div>
                                    <?php elseif ($category === 'diamond'): 
                                        $dcarat = isset($row['diamond_carat']) ? (float)$row['diamond_carat'] : 0.0;
                                        $cut = htmlspecialchars($row['cut'] ?? '', ENT_QUOTES, 'UTF-8');
                                        $color = htmlspecialchars($row['color'] ?? '', ENT_QUOTES, 'UTF-8');
                                        $clarity = htmlspecialchars($row['clarity'] ?? '', ENT_QUOTES, 'UTF-8');
                                    ?>
                                        <div class="meta"><strong>Diamond</strong> — <?php echo number_format($dcarat,3); ?> ct</div>
                                        <div class="meta"><?php if($cut) echo "Cut: $cut &nbsp;"; if($color) echo "Color: $color &nbsp;"; if($clarity) echo "Clarity: $clarity"; ?></div>
                                        <?php if ($row['price_per_carat'] !== null && $row['price_per_carat'] !== ''): ?>
                                            <div class="meta">Price/ct: ₹<?php echo number_format((float)$row['price_per_carat'],2); ?></div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <!-- generic -->
                                        <div class="meta">Category: <?php echo htmlspecialchars($category); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>

                        <td style="width:15%;">₹<?php echo number_format($unit_price, 2); ?></td>

                        <td style="width:15%;">
                            <form method="POST" style="display:flex; gap:8px; align-items:center;">
                                <input type="number" name="qty" class="qty-input" value="<?php echo $qty; ?>" min="1">
                                <input type="hidden" name="cart_id" value="<?php echo $cart_id; ?>">
                                <button type="submit" name="update_qty" class="btn">Update</button>
                            </form>
                        </td>

                        <td style="width:15%;">₹<?php echo number_format($subtotal, 2); ?></td>

                        <td style="width:10%;">
                            <form method="POST">
                                <input type="hidden" name="cart_id" value="<?php echo $cart_id; ?>">
                                <button type="submit" name="remove_item" class="btn remove-btn">Remove</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-row">Total: ₹<?php echo number_format($total, 2); ?></div>
            <a href="checkout.php" class="checkoutbtn">Proceed to Checkout</a>
        <?php endif; ?>
    </div>
</main>

<?php include("includes/footer.html"); ?>

</body>
</html>
