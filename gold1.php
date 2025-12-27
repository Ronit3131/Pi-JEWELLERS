<?php
session_start();
include("includes/db.php"); // Database connection

// ✅ Redirect if user is not logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: signin1.php");
    exit();
}

// Fetch Gold products from DB (expects columns: id, name, price, image, karat, grams)
$query = "SELECT * FROM products WHERE category='gold'";
$result = mysqli_query($conn, $query);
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
                // Safe fields and fallback defaults
                $id = (int) $row['id'];
                $name = htmlspecialchars($row['name'] ?? 'Unnamed', ENT_QUOTES, 'UTF-8');
                $price = isset($row['price']) ? number_format((float)$row['price'], 2) : '0.00';
                $image = htmlspecialchars($row['image'] ?? 'placeholder.jpg', ENT_QUOTES, 'UTF-8');

                // karat and grams might be null if DB not updated; provide sensible defaults
                $karat = isset($row['karat']) && in_array((int)$row['karat'], [10,14,18,22,24]) ? (int)$row['karat'] : 24;
                $grams = isset($row['grams']) ? (float)$row['grams'] : 0.0;

                // calculate purity and pure gold grams
                $purityFraction = $karat / 24.0; // e.g., 22/24
                $pureGrams = $grams * $purityFraction;
            ?>
                <div class="productgld">
                    <img src="img/<?php echo $image; ?>" class="gldimg" alt="<?php echo $name; ?>">
                    <center>
                        <h2 class="gldname"><?php echo $name; ?></h2>

                        <!-- Price -->
                        <p class="gldprice">₹<?php echo $price; ?></p>

                        <!-- Karat and weight info -->
                        <p class="gldmeta">
                            <strong>Karat:</strong> <?php echo $karat; ?>K
                            &nbsp;|&nbsp;
                            <strong>Weight:</strong> <?php echo number_format($grams, 3); ?> g
                        </p>

                        <!-- Pure gold grams (rounded to 3 decimals) -->
                        <p class="gldpure">
                            <strong>Pure gold:</strong> <?php echo number_format($pureGrams, 3); ?> g
                        </p>

                        <!-- Buy form (passes karat & grams to cart.php) -->
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                            <input type="hidden" name="karat" value="<?php echo $karat; ?>">
                            <input type="hidden" name="grams" value="<?php echo number_format($grams, 3, '.', ''); ?>">
                            <button type="submit" class="gldbtn">Buy Now</button>
                        </form>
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

</body>
</html>
