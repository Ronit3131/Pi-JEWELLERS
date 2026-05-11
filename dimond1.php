<?php
require(__DIR__ . "/includes/user_auth.php");

include("includes/db.php");
include("includes/pricing.php");

/* Fetch diamond products */
$query = "SELECT * FROM products WHERE category='diamond'";
$result = mysqli_query($conn, $query);

/* Image helper */
function resolve_public_image_src($imageName){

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

<title>Diamond Collection</title>

<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/footer.css">
<link rel="stylesheet" href="css/dimond.css?v=<?php echo time(); ?>">

<link href="https://fonts.googleapis.com/css2?family=Smythe&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">

</head>

<body>

<?php include("includes/navbar.php"); ?>

<main>

<img src="img/diamond-new.jpg" alt="">

<h1 class="dmdhead">EXPLORE THE PI's Diamond Collection</h1>

<div class="dmdd">

<?php if ($result && mysqli_num_rows($result) > 0): ?>

<?php while ($row = mysqli_fetch_assoc($result)): 

$id = (int)$row['id'];
$name = htmlspecialchars($row['name'] ?? 'Unnamed');

$image = $row['image'] ?? '';
$imgSrc = resolve_public_image_src($image);

/* Diamond Properties */

$carat = isset($row['carat']) ? (float)$row['carat'] : 0;
$carat_display = number_format($carat,3);

$cut = $row['cut'] ?? '';
$color = $row['color'] ?? '';
$clarity = $row['clarity'] ?? '';

$dimensions = $row['dimensions'] ?? '';

/* -----------------------
   Diamond Pricing Engine
----------------------- */

$total_price = getDiamondLivePrice($conn, $carat, $cut, $color, $clarity);

// For display purposes, reverse engineer the price per carat
$price_per_carat = ($carat > 0) ? ($total_price / $carat) : 0;

$price_display = number_format($total_price,2);
$ppc_display = number_format($price_per_carat,2);

?>

<div class="productdmd">

<img src="<?php echo $imgSrc; ?>" class="dmdimg" alt="<?php echo $name; ?>">

<center>

<h2 class="dmdname"><?php echo $name; ?></h2>

<p class="dmdprice">₹<?php echo $price_display; ?></p>

<p class="dmdmeta">

<strong>Carat:</strong> <?php echo $carat_display; ?> ct

<?php if ($cut || $color || $clarity): ?>

&nbsp;|&nbsp;

<?php if ($cut): ?>
<strong>Cut:</strong> <?php echo htmlspecialchars($cut); ?>&nbsp;
<?php endif; ?>

<?php if ($color): ?>
<strong>Color:</strong> <?php echo htmlspecialchars($color); ?>&nbsp;
<?php endif; ?>

<?php if ($clarity): ?>
<strong>Clarity:</strong> <?php echo htmlspecialchars($clarity); ?>
<?php endif; ?>

<?php endif; ?>

</p>

<?php if ($dimensions): ?>
<p class="dmdmeta">
<strong>Dimensions:</strong> <?php echo htmlspecialchars($dimensions); ?>
</p>
<?php endif; ?>

<p class="dmdmeta">
<strong>Price per ct:</strong> ₹<?php echo $ppc_display; ?> /ct
</p>

<form method="POST" action="cart.php" style="display:inline-block; margin-right:5px;">

<input type="hidden" name="product_id" value="<?php echo $id; ?>">

<button type="submit" class="dmdbtn">
Buy Now
</button>

</form>

<button class="dmdbtn" style="background:#fff;color:#9A0162;border:1px solid #9A0162;display:inline-block;padding:10px 15px;" onclick="toggleWishlist(<?php echo $id; ?>, this)">
<i class="fas fa-heart"></i>
</button>

</center>

</div>

<?php endwhile; ?>

<?php else: ?>

<p>No Diamond products available.</p>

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