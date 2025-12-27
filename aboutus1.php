
<?php
session_start();

// Prevent page caching (important for back button issue)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// If user not logged in, redirect
if (!isset($_SESSION['user_id'])) {
    header("Location: signin1.php");
    exit();
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us</title>
  <link rel="stylesheet" href="css/aboutus.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400&display=swap" rel="stylesheet">
  
</head>
<body>
 
  <!-- Navbar -->
  <!-- <div id="navbar"></div> -->
   <?php include("includes/navbar.php"); ?>

  <main>
   
    <div class="section">
      <div class="logosvg">
        <div class="logoabt">
         
          <div class="pi"
               style="color:#9A0162; font-family:'Georgia',serif; display:inline-flex; align-items:center; gap:6px; font-style:oblique;">
            <span style="font-size:200px; font-weight:bold; position:relative; top:-20px;">&pi;</span>
            <span style="font-size:58px; letter-spacing:4px; text-transform:uppercase; font-weight:550;">
              Jewellers
            </span>
          </div>
        </div>
      </div>

      <div class="abttext">
        <h2>Pi GROUP: The Pinnacle of Premium Jewellery.</h2>
        <p>
          Established in 2025 by founder Ronit Patel, Pi Jewellers is redefining luxury. Our name stands for Premium and Impeccable, reflecting our singular mission: to craft extraordinary fine jewellery for the modern connoisseur. We merge audacious design with flawless craftsmanship to create pieces that are as unique and ambitious as you are.
        </p>
        <p>
          For the modern connoisseur, jewellery is a statement. That is why our visionary designs are bold and unforgettable, crafted to stand apart with contemporary elegance. Our master artisans ensure every piece is a testament to perfection, while our commitment to superior, ethically sourced materials is unwavering. It’s time for a new standard in luxury—one that matches your ambition. Experience Pi.
        </p>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <!-- <div id="footer"></div> -->
   <?php include("includes/footer.html"); ?>

  <!-- JS -->
  <script src="js/include.js"></script>

</body>
</html>
