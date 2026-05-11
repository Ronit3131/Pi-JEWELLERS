<?php
require_once('admin_auth.php');
include(__DIR__ . "/../includes/db.php");

// Restrict access
if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsingin.php");
    exit();
}

// Handle form submit
if (isset($_POST['submit'])) {

    $name  = $_POST['name'];
    $karat = $_POST['karat'];
    $grams = $_POST['grams'];

    // Image upload
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    $upload_dir = "../img/";
    move_uploaded_file($tmp_name, $upload_dir . $image);

    // Insert into DB (NO PRICE)
    $query = "INSERT INTO products (name, image, category, karat, grams)
              VALUES ('$name', '$image', 'gold', '$karat', '$grams')";

    mysqli_query($conn, $query);

    header("Location: managegold.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<a href="managegold.php" 
style="
display:inline-block;
margin-bottom:15px;
padding:8px 14px;
background:#9A0162;
color:white;
text-decoration:none;
border-radius:6px;
font-size:14px;
"
onmouseover="this.style.background='#7a014f'"
onmouseout="this.style.background='#9A0162'"
>
← Back to Manage
</a>
<title>Add Gold Product</title>

<style>

body{
font-family:sans-serif;
background:#f4f4f4;
padding:20px;
}

.container{
background:#fff;
padding:20px;
border-radius:8px;
max-width:500px;
margin:auto;
box-shadow:0 2px 6px rgba(0,0,0,0.1);
}

h2{
color:#9A0162;
margin-bottom:15px;
text-align:center;
}

input,select{
width:100%;
padding:8px;
margin-bottom:12px;
border-radius:4px;
border:1px solid #ddd;
}

input[type="submit"]{
background:#9A0162;
color:#fff;
border:none;
padding:10px;
cursor:pointer;
border-radius:4px;
width:100%;
}

input[type="submit"]:hover{
background:#7a014f;
}

label{
font-weight:bold;
}

.note{
font-size:13px;
color:#777;
margin-bottom:15px;
}

</style>

</head>

<body>

<div class="container">

<h2>Add Gold Product</h2>

<p class="note">
Price is calculated automatically using live gold rates.
</p>

<form method="POST" enctype="multipart/form-data">

<label>Name</label>
<input type="text" name="name" required>

<label>Karat</label>
<select name="karat" required>
<option value="24">24K (Pure)</option>
<option value="22">22K</option>
<option value="18">18K</option>
<option value="14">14K</option>
<option value="10">10K</option>
</select>

<label>Weight (grams)</label>
<input type="number" name="grams" step="0.001" placeholder="Example: 3.250" required>

<label>Image</label>
<input type="file" name="image" accept="image/*" required>

<input type="submit" name="submit" value="Add Product">

</form>

</div>

</body>
</html>
