<?php
session_start();
include("includes/db.php");

// ✅ Restrict access (only logged in users can see this page)
if (!isset($_SESSION['user_email'])) {
    header("Location: signin1.php");
    exit();
}

// ✅ Fetch Platinum products from DB
$query = "SELECT * FROM products WHERE category='platinum'";
$result = mysqli_query($conn, $query);

// Helper: resolve public image src so admin/upload path differences don't break images
function resolve_public_image_src($imageName) {
    $imageName = basename($imageName);

    // 1) Try absolute doc-root /img/<file>
    $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/img/' . $imageName;
    if ($imageName && file_exists($docRoot)) {
        return '/img/' . rawurlencode($imageName);
    }

    // 2) Try project relative ../img/ (if this file is in a subfolder)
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
    <title>Platinum Collection</title>
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
    <!-- <link rel="stylesheet" href="css/platinum.css?v=1.0"> -->
     <link rel="stylesheet" href="css/platinum.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Smythe&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <?php include("includes/navbar.php"); ?>

    <main>
        <img src="img/platinum_poster.jpg" alt="">
        <h1 class="plthead">EXPLORE THE PI's Platinum Collection</h1>

        <div class="pltd">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): 
                    // safe fields & defaults
                    $id = (int)$row['id'];
                    $name = htmlspecialchars($row['name'] ?? 'Unnamed', ENT_QUOTES, 'UTF-8');
                    $price = isset($row['price']) ? number_format((float)$row['price'], 2) : '0.00';
                    $image = $row['image'] ?? '';
                    $imgSrc = resolve_public_image_src($image);

                    // purity stored as parts-per-thousand (e.g., 950)
                    $purity = isset($row['purity']) && in_array((int)$row['purity'], [950,900,850], true) ? (int)$row['purity'] : null;

                    // grams (you already have grams column)
                    $grams = isset($row['grams']) ? (float)$row['grams'] : 0.0;

                    // pure platinum grams = grams * (purity / 1000)
                    $pureGrams = ($purity !== null) ? ($grams * ($purity / 1000.0)) : 0.0;
                ?>
                    <div class="productplt">
                        <img src="<?php echo $imgSrc; ?>" class="pltimg" alt="<?php echo $name; ?>">
                        <center>
                            <h2 class="pltname"><?php echo $name; ?></h2>

                            <p class="pltprice">₹<?php echo $price; ?></p>

                            <?php if ($purity !== null): ?>
                                <p class="pltmeta">
                                    <strong>Purity:</strong> Pt <?php echo $purity; ?>
                                    &nbsp;|&nbsp;
                                    <strong>Weight:</strong> <?php echo number_format($grams, 3); ?> g
                                </p>

                                <p class="pltpure">
                                    <strong>Pure platinum:</strong> <?php echo number_format($pureGrams, 3); ?> g
                                </p>
                            <?php else: ?>
                                <!-- Fallback if purity not set (shouldn't happen for platinum rows) -->
                                <p class="pltmeta">
                                    <strong>Weight:</strong> <?php echo number_format($grams, 3); ?> g
                                </p>
                            <?php endif; ?>

                            <form method="POST" action="cart.php">
                                <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                <!-- These are convenience values; cart.php MUST re-verify using DB -->
                                <?php if ($purity !== null): ?>
                                    <input type="hidden" name="purity" value="<?php echo $purity; ?>">
                                <?php endif; ?>
                                <input type="hidden" name="grams" value="<?php echo number_format($grams, 3, '.', ''); ?>">
                                <button type="submit" class="pltbtn">Buy Now</button>
                            </form>
                        </center>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No Platinum products available.</p>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <?php include("includes/footer.html"); ?>

    <!-- JS -->
    <script src="js/include.js"></script>

</body>
</html>
