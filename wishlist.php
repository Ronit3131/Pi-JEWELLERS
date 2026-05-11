<?php
require(__DIR__ . "/includes/user_auth.php"); 
include("includes/db.php");
include("includes/pricing.php");

$user_id = $_SESSION['user_id'] ?? 0;

if($user_id == 0){
    header("Location: signin1.php");
    exit();
}

$query = "
SELECT w.id AS wishlist_id, p.*
FROM wishlist w
JOIN products p ON w.product_id=p.id
WHERE w.user_id=$user_id
ORDER BY w.added_on DESC
";

$result = mysqli_query($conn,$query);
?>
<!DOCTYPE html>
<html>
<head>
<title>Your Wishlist</title>
<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/footer.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body{background:#f6f6f6;font-family:Arial;margin:0;}
.wishlist-container{max-width:1000px;margin:40px auto;padding:20px;}
.cart-item{display:flex;gap:20px;background:#fff;padding:20px;border-radius:14px;margin-bottom:20px;}
.cart-img{width:120px;height:120px;object-fit:cover;}
.add-cart-btn{background:#9A0162;color:#fff;border:none;cursor:pointer;border-radius:6px;padding:10px 15px;text-decoration:none;display:inline-block;margin-top:10px;}
.remove-btn{color:red;cursor:pointer;margin-top:8px;display:inline-block;margin-left:15px;background:none;border:none;font-size:16px;}
</style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<main class="wishlist-container">
<h2>My Wishlist <span style="color:red;"><i class="fas fa-heart"></i></span></h2>

<?php if(!$result || mysqli_num_rows($result) == 0): ?>
<div style="text-align:center; padding:80px 20px;">
    <h2 style="color:#555;">Your Wishlist is Empty</h2>
    <a href="index1.php" style="display:inline-block;background:#9A0162;color:#fff;padding:12px 25px;border-radius:8px;text-decoration:none;margin-top:10px;">Explore Collection</a>
</div>
<?php else: ?>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<?php
$price = 0;
if($row['category']=="gold"){
    if (function_exists('getGoldLivePrice')) {
        $price = getGoldLivePrice($conn,$row['grams'],$row['karat']);
    }
} elseif($row['category']=="platinum"){
    if (function_exists('getPlatinumLivePrice')) {
        $price = getPlatinumLivePrice($conn,$row['grams'],$row['purity']);
    }
} elseif($row['category']=="diamond"){
    $ppc = 0;
    $rateQ = $conn->prepare("SELECT price_per_carat FROM diamond_rates WHERE cut=? AND color=? AND clarity=? LIMIT 1");
    $rateQ->bind_param("sss",$row['cut'],$row['color'],$row['clarity']);
    $rateQ->execute();
    $res = $rateQ->get_result();
    if($res->num_rows > 0) $ppc = (float)$res->fetch_assoc()['price_per_carat'];
    $price = $row['carat'] * $ppc;
}
?>
<div class="cart-item">
<img src="img/<?php echo $row['image']; ?>" class="cart-img">
<div style="flex:1;">
<h3><?php echo $row['name']; ?></h3>
<p>₹<?php echo number_format($price,2); ?></p>
<div>
<form method="POST" action="cart.php" style="display:inline;">
<input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
<button type="submit" class="add-cart-btn">Move to Cart</button>
</form>
<button class="remove-btn" onclick="removeFromWishlist(<?php echo $row['id']; ?>)">Remove</button>
</div>
</div>
</div>
<?php endwhile; ?>

<?php endif; ?>
</main>
<?php include("includes/footer.html"); ?>

<script>
function removeFromWishlist(productId){
    if(confirm('Remove this item from your wishlist?')){
        fetch("wishlist_action.php",{
            method:"POST",
            headers:{"Content-Type":"application/x-www-form-urlencoded"},
            body:`action=remove&product_id=${productId}`
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.status=='removed'){ location.reload(); }
            else { alert(data.message || 'Error occurred'); }
        });
    }
}
</script>
</body>
</html>
