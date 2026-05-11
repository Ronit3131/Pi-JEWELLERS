<?php
require(__DIR__ . "/includes/user_auth.php");

include("includes/db.php");
?>

 

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="css/navbar.css">
    <!-- <link rel="stylesheet" href="css/footer.css"> -->
    <!-- <link rel="stylesheet" href="css/home.css"> -->
    <link rel="stylesheet" href="css/slider.css">
    <link href="https://fonts.googleapis.com/css2?family=Smythe&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Charm:wght@400;700&display=swap" rel="stylesheet">

<style>
    * {
  margin: 0;
  padding: 0;
  scrollbar-width: none;
  scroll-behavior: smooth;
}

.wlc {

  font-family: 'Charm', sans-serif;
  text-transform: uppercase;
  font-size: 3rem;
  font-weight: 800;
  color: #9a0162;
  margin: 0;
  padding: 0;
}

.line {
  font-family: 'Alice', serif;
  font-size: 0.9rem;
  color: #444;
  margin: 0;
  padding: 0;
}

.welcuser {
  margin: 30px 0;
}

main {
  text-align: center;
}

h1 {
  font-family: 'Smythe', serif;
  font-size: 5rem;
  text-transform: uppercase;
  letter-spacing: 5px;
  margin: 90px 0 70px 0;
}


.allcoll {
  width: 100%;
  display: grid;

  /* EXACT 3 columns */
  grid-template-columns: repeat(3, 350px);

  /* EXACT 2 rows */
  grid-template-rows: repeat(2, auto);

  justify-content: center;
  /* center whole grid */
  gap: 30px;
  margin: 0 0 30px 0;
}

.jewelcoll {
  border-radius: 25px;
  height: 85vh;
  width: 350px;
  background-color: whitesmoke;
  transition: 0.3s ease;
}

.jewelcoll:hover {
  transform: scale(1.08);
}



.jewelcoll img {
  border-radius: 25px 25px 0 0;
  width: 350px;
  height: 450px;
  object-fit: cover;
}


.selctline {
  color: #9a0162;
  font-size: 2rem;
}

.offer {
  color: #222;
  font-size: 1.4rem;
  font-family: 'Smythe', serif;
  letter-spacing: 1.5px;
  padding: 10px 15px 15px 0;
  text-align: center;
}




.offbtn {
  background: linear-gradient(130deg, #FFD700, #FFA500);
  border: none;
  border-radius: 20px;
  padding: 12px 30px;
  cursor: pointer;
  align-items: center;

}

.offbtn .clkoff {
  text-decoration: none;
  color: #fff;
  font-weight: bold;
  font-size: 25px;
}

.offbtn:hover {

  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
  background: linear-gradient(130deg, #FFA500, #FFD700);
}


.features {
  margin: 90px 0 0 0;
  text-align: center;
}



.icon-line {
  stroke: #9a0162;
  stroke-width: 10;
  stroke-linecap: round;
  stroke-linejoin: round;
  fill: none;
}

.icon-fill {
  fill: #9a0162;
}

.feature-title {
  font-family: 'Poppins', sans-serif;
  font-size: 40px;
  letter-spacing: 2px;
  font-weight: 600;
  fill: #9a0162;
  text-anchor: middle;
}

.feature-sub {
  font-family: 'Poppins', sans-serif;
  font-size: 28px;
  letter-spacing: 2px;
  font-weight: 600;
  fill: #9a0162;
  text-anchor: middle;
}

.circle-bg {
  fill: #fff8f0;
  stroke: #9a0162;
  stroke-width: 10;
}

.icon-box {
  fill: none;
  stroke: #9a0162;
  stroke-width: 10;
  rx: 16;
  ry: 16;
}

.featursicon {
  width: 95vw;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
}





.featursicon svg {
  width: 90vw;
  height: auto;
  display: block;
  margin: -70px 0 100px 0;
}

.feature-title,
.feature-sub {
  text-anchor: middle;
  dominant-baseline: middle;
}
</style>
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
            <?php
$coll_query = "SELECT * FROM index_collections";
$coll_result = mysqli_query($conn, $coll_query);
if ($coll_result && mysqli_num_rows($coll_result) > 0) {
    while ($coll = mysqli_fetch_assoc($coll_result)) {
?>
            <div class="jewelcoll">
                <img src="img/<?php echo htmlspecialchars($coll['image']); ?>" class="selectimg" alt="">
                <p class="selctline"><?php echo htmlspecialchars($coll['name']); ?></p>
                <p class="offer"><?php echo htmlspecialchars($coll['description']); ?></p>
                <button class="offbtn"><a class="clkoff" href="<?php echo htmlspecialchars($coll['link']); ?>">Buy Now</a></button>
            </div>
            <?php
    }
}
else {
    echo "<p style='text-align:center;'>No collections available at this moment.</p>";
}
?>
        </div>

        <!-- Features -->
        <?php include("includes/featuricon1.html"); ?>
    </main>

    <!-- Footer -->
    <?php include("includes/footer.html"); ?>

    <script src="js/slider.js"></script>
</body>
</html>
