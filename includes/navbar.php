

<?php
// require(__DIR__ . "/includes/auth.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pi Jewellers</title>
    <!-- <link rel="stylesheet" href="css/navbar.css"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> -->


<style>
   * {
     padding: 0;
     margin: 0;

 }


 .logo {
     display: flex;
     align-items: center;
     padding-left: 40px;
 }

 nav {
     background-color: #F2E9E9;
     display: flex;
     justify-content: space-between;
     height: 15vh;
 }



 nav ul {
     display: flex;
     align-items: center;
 }

 nav ul li {
     display: inline-block;
     align-items: center;

     margin: 15px;
     font-size: 30px;
 }

 nav ul li a {
     font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
     text-decoration: none;
     cursor: pointer;

 }

 nav ul li a:hover {
     color: #9A0162;
     background-color: #e6dcdc;

 }

 .icon-only-logout {
     background: none;
     border: none;
     color: #e74c3c;
     font-size: 22px;
     cursor: pointer;
 }

 .icon-only-logout:hover {
     color: #c0392b;
 }




 .nev {
     font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
     text-decoration: none;
     color: rgb(52, 52, 52);
     cursor: pointer;
     font-size: 26px;
     font-weight: 480;
 }  
</style>


</head>

<body>
    <header>
        <nav>
            <div class="logo">
                <!-- <h3>Pi JEWELLERS</h3> -->
                <!-- <img src="img/logo2.png" alt="logo"> -->
                <!-- <img src="img/logo2.png" alt=""> -->
                <!-- <img src="img/logo5.png" alt=""> -->
                <div class="pi"
                    style="color:#9A0162; font-family:'Georgia',serif; display:inline-flex; align-items:center; gap:6px; font-style:oblique;">

                    <span style="font-size:80px; font-weight:bold; position:relative; top:-10px;">&pi;</span>
                    <span
                        style="font-size:28px; letter-spacing:4px; text-transform:uppercase; font-weight:550;">Jewellers</span>
                </div>

            </div>
            <ul>
                <li><a class="nev" href="index1.php" >HOME</a></li>
                <li><a class="nev" href="aboutus1.php" >ABOUT US</a></li>
                <li><a class="nev" href="contactus1.php" >CONTACT US</a></li>
                <li><a class="nev" href="cart.php" >CART</a></li>
                <!-- <li><a href="myorders.php" target="_blank">My ORDERS</a></li> -->
                <li><a class="nev" href="myorders.php">ORDERS</a></li>
                <li><a class="nev" href="wishlist.php"><i class="fas fa-heart"></i></a></li>
                <li>
                    <a href="logout.php" class="icon-only-logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </li>

            </ul>
        </nav>
    </header>



</body>

</html>