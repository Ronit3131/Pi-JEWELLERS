<?php
session_start();
include("includes/db.php");

// ✅ Redirect if user is not logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: signin1.php");
    exit();
}
// Prevent page caching (important for back button issue)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

?>
 

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="css/navbar.css">
    <!-- <link rel="stylesheet" href="css/footer.css"> -->
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/slider.css">
    <link href="https://fonts.googleapis.com/css2?family=Smythe&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Charm:wght@400;700&display=swap" rel="stylesheet">


</head>
<body>

    <!-- Navbar -->
    <?php include("includes/navbar.php"); ?>

    <!-- Slider -->
    <?php include("includes/slider1.html"); ?>

    <!-- Home Page Content -->
    <main>
        <div class="welcuser">
            <h1 class="wlc" >Welcome to Pi Jewellers, Ronit</h1>
            <p class="line">Your trusted partner for Diamond, Gold, and Platinum jewellery.</p>
        </div>

        <h1 class="coll">Pi collection</h1>

        <!-- Collections -->
        <div class="allcoll">
            <div class="jewelcoll">
                <img src="img/goldcoll.avif" class="selectimg" alt="">
                <p class="selctline">Gold Selection</p>
                <p class="offer">New Arrivals</p>
                <button class="offbtn"><a class="clkoff" href="gold1.php">Buy Now</a></button>
            </div>
            <div class="jewelcoll">
                <img src="img/dimondcoll.avif" class="selectimg" alt="">
                <p class="selctline">Diamond Selection</p>
                <p class="offer">50% Off Now</p>
                <button class="offbtn"><a class="clkoff" href="dimond1.php">Buy Now</a></button>
            </div>
            <div class="jewelcoll">
                <img src="img/platcoll.avif" class="selectimg" alt="">
                <p class="selctline">Platinum Selection</p>
                <p class="offer">Jewels On Sale</p>
                <button class="offbtn"><a class="clkoff" href="platinum1.php">Buy Now</a></button>
            </div>
        </div>

        <!-- Features -->
        <?php include("includes/featuricon1.html"); ?>
    </main>

    <!-- Footer -->
    <?php include("includes/footer.html"); ?>

    <script src="js/slider.js"></script>
</body>
</html>
