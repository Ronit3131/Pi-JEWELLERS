<?php
require(__DIR__ . "/includes/user_auth.php"); 
 
include("includes/db.php");
include("includes/pricing.php");

// ✅ Get user_id
$user_id = $_SESSION['user_id'] ?? 0;

if($user_id == 0){
    header("Location: signin1.php");
    exit();
}

/* ================= ADD TO CART ================= */
if(isset($_POST['product_id'])){

    $product_id = intval($_POST['product_id']);

    $check = mysqli_query($conn,"
    SELECT * FROM cart 
    WHERE user_id=$user_id AND product_id=$product_id
    ");

    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn,"
        UPDATE cart 
        SET quantity = quantity + 1 
        WHERE user_id=$user_id AND product_id=$product_id
        ");
    } else {
        mysqli_query($conn,"
        INSERT INTO cart (user_id, product_id, quantity)
        VALUES ($user_id, $product_id, 1)
        ");
    }

    header("Location: cart.php");
    exit();
}

/* ================= AJAX ================= */
if(isset($_POST['ajax'])){
    
    $id = intval($_POST['id']);
    $action = $_POST['action'] ?? '';

    if($action=="increase"){
        mysqli_query($conn,"UPDATE cart SET quantity=quantity+1 WHERE id=$id AND user_id=$user_id");
    }

    if($action=="decrease"){
        mysqli_query($conn,"UPDATE cart SET quantity=GREATEST(quantity-1,1) WHERE id=$id AND user_id=$user_id");
    }

    if($action=="remove"){
        mysqli_query($conn,"DELETE FROM cart WHERE id=$id AND user_id=$user_id");
    }

    echo json_encode(["status"=>"ok"]);
    exit();
}

/* ================= CART ================= */
$query = "
SELECT cart.id AS cart_id, cart.quantity, p.*
FROM cart
JOIN products p ON cart.product_id=p.id
WHERE cart.user_id=$user_id
";

$result = mysqli_query($conn,$query);

$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>

<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/footer.css">

<style>
body{background:#f6f6f6;font-family:Arial;margin:0;}
.cart-container{max-width:1000px;margin:40px auto;padding:20px;}

.cart-item{display:flex;gap:20px;background:#fff;padding:20px;border-radius:14px;margin-bottom:20px;}
.cart-img{width:120px;height:120px;object-fit:cover;}

.qty-btn{width:35px;height:35px;background:#9A0162;color:#fff;border:none;cursor:pointer;border-radius:6px;}
.remove-btn{color:red;cursor:pointer;margin-top:8px;display:inline-block;}

.cart-summary{background:#fff;padding:25px;border-radius:14px;margin-top:20px;text-align:right;}
.checkout-btn{margin-top:15px;display:inline-block;background:#9A0162;color:#fff;padding:12px 25px;border-radius:10px;text-decoration:none;}
.features-box{
display:flex;
flex-wrap:wrap;
gap:10px;
background:#fff;
padding:15px;
border-radius:12px;
margin-top:20px;
justify-content:space-between;
}

.feature{
flex:1 1 180px;
background:#f9f9f9;
padding:10px;
border-radius:8px;
font-size:14px;
text-align:center;
font-weight:500;
}
</style>

</head>

<body>

<?php include("includes/navbar.php"); ?>

<main class="cart-container">

<h2>Your Cart</h2>

<?php if(mysqli_num_rows($result) == 0): ?>

<!-- ================= EMPTY CART ================= -->
<div style="text-align:center; padding:80px 20px;">
    <h2 style="color:#555;">🛒 Your Cart is Empty</h2>
    
    <p style="color:#888; margin:15px 0;">
        Looks like you haven’t added anything yet.
    </p>

    <a href="index1.php" 
       style="
       display:inline-block;
       background:#9A0162;
       color:#fff;
       padding:12px 25px;
       border-radius:8px;
       text-decoration:none;
       font-weight:bold;
       ">
       Continue Shopping
    </a>
</div>

<?php else: ?>

<!-- ================= CART ITEMS ================= -->

<?php while($row = mysqli_fetch_assoc($result)): ?>

<?php
$price = 0;

if($row['category']=="gold"){
    $price = getGoldLivePrice($conn,$row['grams'],$row['karat']);
}
elseif($row['category']=="platinum"){
    $price = getPlatinumLivePrice($conn,$row['grams'],$row['purity']);
}
elseif($row['category']=="diamond"){
    $ppc = 0;
    $rateQ = $conn->prepare("
    SELECT price_per_carat FROM diamond_rates
    WHERE cut=? AND color=? AND clarity=? LIMIT 1
    ");
    $rateQ->bind_param("sss",$row['cut'],$row['color'],$row['clarity']);
    $rateQ->execute();
    $res = $rateQ->get_result();

    if($res->num_rows > 0){
        $ppc = (float)$res->fetch_assoc()['price_per_carat'];
    }

    $price = $row['carat'] * $ppc;
}

$subtotal = $price * $row['quantity'];
$total += $subtotal;
?>

<div class="cart-item">

<img src="img/<?php echo $row['image']; ?>" class="cart-img">

<div style="flex:1;">
<h3><?php echo $row['name']; ?></h3>

<p>₹<?php echo number_format($price,2); ?></p>

<div>
<button class="qty-btn" onclick="updateCart(<?php echo $row['cart_id']; ?>,'decrease')">-</button>

<span><?php echo $row['quantity']; ?></span>

<button class="qty-btn" onclick="updateCart(<?php echo $row['cart_id']; ?>,'increase')">+</button>
</div>

<p>Subtotal: ₹<?php echo number_format($subtotal,2); ?></p>

<span class="remove-btn" onclick="updateCart(<?php echo $row['cart_id']; ?>,'remove')">
Remove
</span>

</div>

</div>

<?php endwhile; ?>
<!-- features -->
 <div class="features-box">

<div class="feature">💰 Affordable Price</div>

<div class="feature">🔄 31 Day Exchange</div>

<div class="feature">♻ Lifetime Maintenance</div>

<div class="feature">💎 100% Certified Jewellery</div>

<div class="feature">🚚 Free Shipping above ₹50,000</div>

</div>
<div class="cart-summary">
<h2>Total: ₹<?php echo number_format($total,2); ?></h2>

<a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
</div>

<?php endif; ?>

</main>

<?php include("includes/footer.html"); ?>

<script>
function updateCart(id,action){
fetch("cart.php",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:`ajax=1&id=${id}&action=${action}`
})
.then(res=>res.json())
.then(()=>location.reload());
}
</script>

</body>
</html>