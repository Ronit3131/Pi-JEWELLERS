
<?php
require_once('admin_auth.php');
include("../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsingin.php");
    exit();
}

/* TOTAL SALES */
$sales_query = "SELECT SUM(total) AS total_sales FROM orders";
$sales_result = mysqli_query($conn, $sales_query);
$sales_row = mysqli_fetch_assoc($sales_result);
$total_sales = $sales_row['total_sales'] ?? 0;

/* TOTAL ORDERS */
$order_query = "SELECT COUNT(*) AS total_orders FROM orders";
$order_result = mysqli_query($conn, $order_query);
$order_row = mysqli_fetch_assoc($order_result);
$total_orders = $order_row['total_orders'] ?? 0;

/* TOTAL CONTACT MESSAGES */
$msg_query = "SELECT COUNT(*) AS total_messages FROM contact_messages";
$msg_result = mysqli_query($conn, $msg_query);
$msg_row = mysqli_fetch_assoc($msg_result);
$total_messages = $msg_row['total_messages'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PI Jewellers Admin Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}

body{
display:flex;
background:#f4f6f9;
}

/* SIDEBAR */

.sidebar{
width:240px;
height:100vh;
background:#9A0162;
color:white;
padding:20px;
position:fixed;
}

.sidebar h2{
text-align:center;
margin-bottom:40px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
margin-bottom:10px;
border-radius:6px;
transition:0.3s;
}

.sidebar a:hover{
background:#7a014f;
}

/* MAIN AREA */

.main{
margin-left:240px;
width:100%;
padding:20px;
}

/* TOPBAR */

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
background:white;
padding:15px 20px;
border-radius:8px;
box-shadow:0 2px 8px rgba(0,0,0,0.1);
margin-bottom:20px;
}

/* DASHBOARD CARDS */

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
}

.card{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 2px 10px rgba(0,0,0,0.08);
display:flex;
justify-content:space-between;
align-items:center;
}

.card i{
font-size:30px;
color:#9A0162;
}

.card h3{
font-size:24px;
margin-bottom:5px;
}

.card p{
color:gray;
}

/* QUICK LINKS */

.quick-links{
margin-top:30px;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
}

.quick-links a{
background:#9A0162;
color:white;
text-decoration:none;
padding:15px;
border-radius:8px;
text-align:center;
transition:0.3s;
}

.quick-links a:hover{
background:#7a014f;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<!-- <h2>PI Jewellers</h2> -->
 <div class="logo">
   
<!-- PI Jewellers Logo -->
<svg width="220" height="70" viewBox="0 0 220 70" xmlns="http://www.w3.org/2000/svg">

<style>
.pi-text{
font-family: Georgia, serif;
font-weight: 600;
letter-spacing:4px;
fill:white;
}

.pi-symbol{
font-family: Georgia, serif;
font-weight:bold;
fill:white;
}
</style>

<text x="0" y="50" font-size="60" class="pi-symbol">π</text>

<text x="55" y="45" font-size="22" class="pi-text">
JEWELLERS
</text>

</svg>


</div>

<a href="admindashboard.php"><i class="fa fa-home"></i> Dashboard</a>
<a href="manageindex.php"><i class="fa fa-list"></i> Manage Index Page</a>
<a href="manageprice.php"><i class="fa fa-coins"></i> Manage Prices</a>
<a href="managedimond.php"><i class="fa fa-gem"></i> Diamond Products</a>
<a href="managegold.php"><i class="fa fa-ring"></i> Gold Products</a>
<a href="manageplatinum.php"><i class="fa fa-crown"></i> Platinum Products</a>
<a href="orders.php"><i class="fa fa-box"></i> Orders</a>
<a href="managecart.php"><i class="fa fa-shopping-cart"></i> Cart</a>
<a href="manage_users.php">Manage Users</a>
<a href="managecontact.php"><i class="fa fa-envelope"></i> Contact Messages</a>
<a href="managewishlist.php"><i class="fa fa-heart"></i> Manage Wishlist</a>
<a href="adminlogout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>

</div>

<!-- MAIN CONTENT -->

<div class="main">

<div class="topbar">

<h2>Pi'S Admin Dashboard</h2>

<div>
Welcome, <?php echo $_SESSION['admin_email']; ?>
</div>

</div>

<!-- DASHBOARD CARDS -->

<div class="cards">

<div class="card">

<div>
<h3><?php echo $total_orders; ?></h3>
<p>Total Orders</p>
</div>

<i class="fa fa-box"></i>

</div>

<div class="card">

<div>
<h3><?php echo $total_messages; ?></h3>
<p>Contact Messages</p>
</div>

<i class="fa fa-envelope"></i>

</div>

<div class="card">

<div>
<h3>₹<?php echo number_format($total_sales, 2); ?></h3>
<p>Total Sales</p>
</div>

<i class="fa fa-chart-line"></i>

</div>

</div>

<!-- QUICK LINKS -->

<div class="quick-links">

<a href="manageindex.php">Manage Index Page</a>
<a href="managedimond.php">Manage Diamond</a>
<a href="managegold.php">Manage Gold</a>
<a href="manageplatinum.php">Manage Platinum</a>
<a href="orders.php">Manage Orders</a>
<a href="manage_users.php">Manage Users</a>
<a href="managecontact.php">View Messages</a>
<a href="managewishlist.php">Manage Wishlist</a>
<!-- <a href="manageprice.php"><i class="fa fa-coins"></i> Manage Prices</a> -->

</div>

</div>


</body>
</html>

