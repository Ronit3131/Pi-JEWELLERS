<?php
require(__DIR__ . "/includes/user_auth.php");

include("includes/db.php");


// LIVE PRICING
include("includes/pricing.php");

// Fetch Platinum products
$query = "SELECT * FROM products WHERE category='platinum'";
$result = mysqli_query($conn, $query);


// Helper to resolve image path
function resolve_public_image_src($imageName) {

    $imageName = basename($imageName);

    $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/img/' . $imageName;
    if ($imageName && file_exists($docRoot)) {
        return '/img/' . rawurlencode($imageName);
    }

    $upOne = __DIR__ . '/../img/' . $imageName;
    if ($imageName && file_exists($upOne)) {
        return '../img/' . rawurlencode($imageName);
    }

    $local = __DIR__ . '/img/' . $imageName;
    if ($imageName && file_exists($local)) {
        return 'img/' . rawurlencode($imageName);
    }

    return '/img/placeholder.jpg';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Platinum Collection</title>

<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/footer.css">
<link rel="stylesheet" href="css/platinum.css?v=<?php echo time(); ?>">

<link href="https://fonts.googleapis.com/css2?family=Smythe&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">

</head>

<body>

<?php include("includes/navbar.php"); ?>

<main>

<img src="img/platinum_poster.jpg" alt="">

<h1 class="plthead">EXPLORE THE PI's Platinum Collection</h1>

<div class="pltd">

<?php if ($result && mysqli_num_rows($result) > 0): ?>

<?php while ($row = mysqli_fetch_assoc($result)): 

$id = (int)$row['id'];
$name = htmlspecialchars($row['name'] ?? 'Unnamed', ENT_QUOTES, 'UTF-8');
$image = $row['image'] ?? '';
$imgSrc = resolve_public_image_src($image);

/* -----------------------------
   Product Metal Data
----------------------------- */

$purity = isset($row['purity']) ? (int)$row['purity'] : 950;
$grams = isset($row['grams']) ? (float)$row['grams'] : 0.0;

/* -----------------------------
   Pure Platinum Weight
----------------------------- */

$pureGrams = $grams * ($purity / 1000);

/* -----------------------------
   LIVE PLATINUM PRICE
----------------------------- */

$livePrice = getPlatinumLivePrice($conn, $grams, $purity);
$price = number_format($livePrice, 2);

?>

<div class="productplt">

<img src="<?php echo $imgSrc; ?>" class="pltimg" alt="<?php echo $name; ?>">

<center>

<h2 class="pltname"><?php echo $name; ?></h2>

<p class="pltprice">₹<?php echo $price; ?></p>

<p class="pltmeta">
<strong>Purity:</strong> Pt <?php echo $purity; ?>
&nbsp;|&nbsp;
<strong>Weight:</strong> <?php echo number_format($grams, 3); ?> g
</p>

<p class="pltpure">
<strong>Pure platinum:</strong> <?php echo number_format($pureGrams, 3); ?> g
</p>

<form method="POST" action="cart.php" style="display:inline-block; margin-right:5px;">

<input type="hidden" name="product_id" value="<?php echo $id; ?>">
<input type="hidden" name="purity" value="<?php echo $purity; ?>">
<input type="hidden" name="grams" value="<?php echo number_format($grams,3,'.',''); ?>">

<button type="submit" class="pltbtn">Buy Now</button>

</form>

<button class="pltbtn" style="background:#fff;color:#9A0162;border:1px solid #9A0162;display:inline-block;padding:10px 15px;" onclick="toggleWishlist(<?php echo $id; ?>, this)">
<i class="fas fa-heart"></i>
</button>

</center>

</div>

<?php endwhile; ?>

<?php else: ?>

<p>No Platinum products available.</p>

<?php endif; ?>

</div>

</main>

<?php include("includes/footer.html"); ?>

<script src="js/include.js"></script>

<script>
function toggleWishlist(productId, btn) {
    fetch("wishlist_action.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:`action=add&product_id=${productId}`
    })
    .then(res=>res.json())
    .then(data=>{
        if(data.status=='added'){
            btn.style.background = '#9A0162';
            btn.style.color = '#fff';
        } else if(data.status=='removed'){
            btn.style.background = '#fff';
            btn.style.color = '#9A0162';
        } else {
            alert(data.message || 'Please log in to add to wishlist');
        }
    })
    .catch(err => console.error(err));
}
</script>

</body>
</html>