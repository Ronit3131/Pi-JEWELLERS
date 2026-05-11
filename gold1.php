<?php
require(__DIR__ . "/includes/user_auth.php");

include("includes/db.php");

// Include live pricing system
include("includes/pricing.php");

// Fetch Gold products
$query = "SELECT * FROM products WHERE category='gold'";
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
<title>Gold Collection</title>

<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/footer.css">
<link rel="stylesheet" href="css/gold.css?v=<?php echo time(); ?>">

<link href="https://fonts.googleapis.com/css2?family=Smythe&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">
</head>
<body>

<?php include("includes/navbar.php"); ?>

<main>
    <img src="img/gold_poster.jpg" alt="">
    <h1 class="gldhead">EXPLORE THE PI's GOLD Collection</h1>

    <div class="goldd">
        <?php if($result && mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): 

                $id = (int) $row['id'];
                $name = htmlspecialchars($row['name'] ?? 'Unnamed', ENT_QUOTES, 'UTF-8');
                $image = htmlspecialchars($row['image'] ?? 'placeholder.jpg', ENT_QUOTES, 'UTF-8');

                // Get karat and grams safely
                $karat = isset($row['karat']) ? (int)$row['karat'] : 24;
                $grams = isset($row['grams']) ? (float)$row['grams'] : 0.0;

                // LIVE PRICE CALCULATION (Correct Place)
                $unit_price = getGoldLivePrice($conn, $grams, $karat);
                $price = number_format($unit_price, 2);

                // Calculate purity
                $purityFraction = $karat / 24.0;
                $pureGrams = $grams * $purityFraction;
            ?>
                <div class="productgld">
                    <img src="img/<?php echo $image; ?>" class="gldimg" alt="<?php echo $name; ?>">

                    <center>
                        <h2 class="gldname"><?php echo $name; ?></h2>

                        <!-- Live Price -->
                        <p class="gldprice">₹<?php echo $price; ?></p>

                        <p class="gldmeta">
                            <strong>Karat:</strong> <?php echo $karat; ?>K
                            &nbsp;|&nbsp;
                            <strong>Weight:</strong> <?php echo number_format($grams, 3); ?> g
                        </p>

                        <p class="gldpure">
                            <strong>Pure gold:</strong> <?php echo number_format($pureGrams, 3); ?> g
                        </p>

                        <form method="POST" action="cart.php" style="display:inline-block; margin-right:5px;">
                            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                            <input type="hidden" name="karat" value="<?php echo $karat; ?>">
                            <input type="hidden" name="grams" value="<?php echo number_format($grams, 3, '.', ''); ?>">
                            <button type="submit" class="gldbtn">Buy Now</button>
                        </form>
                        <button class="gldbtn" style="background:#fff;color:#9A0162;border:1px solid #9A0162;display:inline-block;padding:10px 15px;" onclick="toggleWishlist(<?php echo $id; ?>, this)">
                            <i class="fas fa-heart"></i>
                        </button>
                    </center>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No Gold products available.</p>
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