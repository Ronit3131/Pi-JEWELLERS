<?php
session_start();
include("includes/db.php"); // Database connection

// ✅ Redirect if user is not logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: signin1.php");
    exit();
}

// Fetch Diamond products from DB
$query = "SELECT * FROM products WHERE category='diamond'";
$result = mysqli_query($conn, $query);

// Helper: resolve public image src robustly so admin upload paths don't break public page
function resolve_public_image_src($imageName) {
    $imageName = basename($imageName);

    // 1) Try absolute doc-root /img/<file>
    $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/img/' . $imageName;
    if ($imageName && file_exists($docRoot)) {
        return '/img/' . rawurlencode($imageName);
    }

    // 2) Try project relative ../img/ (if this file lives in a subfolder)
    $upOne = __DIR__ . '/../img/' . $imageName;
    if ($imageName && file_exists($upOne)) {
        return '../img/' . rawurlencode($imageName);
    }

    // 3) Try local img/ relative to this file
    $local = __DIR__ . '/img/' . $imageName;
    if ($imageName && file_exists($local)) {
        return 'img/' . rawurlencode($imageName);
    }

    // 4) Fallback placeholder (ensure placeholder exists at /img/placeholder.jpg)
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
    <!-- <link rel="stylesheet" href="css/dimond.css?v=1.0"> -->
     <link rel="stylesheet" href="css/dimond.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Smythe&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <?php include("includes/navbar.php"); ?>
    
    <main>
        <img src="img/diamond-new.jpg" alt="">
        <h1 class="dmdhead">EXPLORE THE PI's Diamond Collection</h1>

        <div class="dmdd">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): 
                    // safe fields & sensible defaults
                    $id = (int)$row['id'];
                    $name = htmlspecialchars($row['name'] ?? 'Unnamed', ENT_QUOTES, 'UTF-8');
                    $image = $row['image'] ?? '';
                    $imgSrc = resolve_public_image_src($image);

                    // carat (3 decimals)
                    $carat = isset($row['carat']) ? (float)$row['carat'] : 0.0;
                    $carat_display = number_format($carat, 3);

                    // 4Cs and optional dimensions
                    $cut = isset($row['cut']) ? htmlspecialchars($row['cut'], ENT_QUOTES, 'UTF-8') : null;
                    $color = isset($row['color']) ? htmlspecialchars($row['color'], ENT_QUOTES, 'UTF-8') : null;
                    $clarity = isset($row['clarity']) ? htmlspecialchars($row['clarity'], ENT_QUOTES, 'UTF-8') : null;
                    $dimensions = isset($row['dimensions']) ? htmlspecialchars($row['dimensions'], ENT_QUOTES, 'UTF-8') : null;

                    // pricing: prefer price_per_carat if present
                    $price_per_ct = isset($row['price_per_carat']) && $row['price_per_carat'] !== null ? (float)$row['price_per_carat'] : null;
                    if ($price_per_ct !== null) {
                        $total_price = $carat * $price_per_ct;
                        $price_display = number_format($total_price, 2);
                        $ppc_display = number_format($price_per_ct, 2);
                    } else {
                        // fallback to 'price' column
                        $total_price = isset($row['price']) ? (float)$row['price'] : 0.0;
                        $price_display = number_format($total_price, 2);
                        $ppc_display = null;
                    }
                ?>
                    <div class="productdmd">
                        <img src="<?php echo $imgSrc; ?>" class="dmdimg" alt="<?php echo $name; ?>">
                        <center>
                            <h2 class="dmdname"><?php echo $name; ?></h2>

                            <!-- Price -->
                            <p class="dmdprice">₹<?php echo $price_display; ?></p>

                            <!-- Carat & 4Cs -->
                            <p class="dmdmeta">
                                <strong>Carat:</strong> <?php echo $carat_display; ?> ct
                                <?php if ($cut || $color || $clarity): ?>
                                    &nbsp;|&nbsp;
                                    <?php if ($cut): ?><strong>Cut:</strong> <?php echo $cut; ?>&nbsp;<?php endif; ?>
                                    <?php if ($color): ?><strong>Color:</strong> <?php echo $color; ?>&nbsp;<?php endif; ?>
                                    <?php if ($clarity): ?><strong>Clarity:</strong> <?php echo $clarity; ?><?php endif; ?>
                                <?php endif; ?>
                            </p>

                            <!-- Dimensions if present -->
                            <?php if ($dimensions): ?>
                                <p class="dmdmeta"><strong>Dimensions:</strong> <?php echo $dimensions; ?></p>
                            <?php endif; ?>

                            <!-- Price per ct if applicable -->
                            <?php if ($ppc_display !== null): ?>
                                <p class="dmdmeta"><strong>Price per ct:</strong> ₹<?php echo $ppc_display; ?> /ct</p>
                            <?php endif; ?>

                            <form method="POST" action="cart.php">
                                <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                <!-- convenience only: cart.php MUST re-query DB for authoritative carat/price -->
                                <input type="hidden" name="carat" value="<?php echo number_format($carat, 3, '.', ''); ?>">
                                <button type="submit" class="dmdbtn">Buy Now</button>
                            </form>
                        </center>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No Diamond products available.</p>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <?php include("includes/footer.html"); ?>

    <!-- JS -->
    <script src="js/include.js"></script>

</body>
</html>
