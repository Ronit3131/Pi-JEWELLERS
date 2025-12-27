<?php
session_start();
include(__DIR__ . "/../includes/db.php");

// Restrict access
if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsingin.php");
    exit();
}

// Handle form submit
if (isset($_POST['submit'])) {
    $name  = $_POST['name'];
    $price = $_POST['price'];
    $karat = $_POST['karat'];
    $grams = $_POST['grams'];

    // Image upload
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $upload_dir = "img/";
    move_uploaded_file($tmp_name, $upload_dir . $image);

    // Insert into DB
    $query = "INSERT INTO products (name, price, image, category, karat, grams)
              VALUES ('$name', '$price', '$image', 'gold', '$karat', '$grams')";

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
<title>Add Gold Product</title>
<style>
body { font-family: sans-serif; background-color: #f4f4f4; padding: 20px; }
.container { background-color: #fff; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
h2 { color: #9A0162; margin-bottom: 15px; text-align: center; }
input[type="text"], input[type="number"], input[type="file"], select {
    width: 100%; padding: 8px; margin-bottom: 10px; border-radius: 4px; 
    border: 1px solid #ddd;
}
input[type="submit"] {
    background-color: #9A0162; color: #fff; border: none; padding: 10px 15px;
    cursor: pointer; border-radius: 4px; width: 100%;
}
input[type="submit"]:hover { background-color: #7a014f; }
label { font-weight: bold; }
</style>
</head>
<body>

<div class="container">
    <h2>Add Gold Product</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Price (₹):</label>
        <input type="number" name="price" required>

        <label>Karat:</label>
        <select name="karat" required>
            <option value="24">24K (Pure)</option>
            <option value="22">22K</option>
            <option value="18">18K</option>
            <option value="14">14K</option>
            <option value="10">10K</option>
        </select>

        <label>Weight (grams):</label>
        <input type="number" name="grams" step="0.001" placeholder="e.g. 3.250" required>

        <label>Image:</label>
        <input type="file" name="image" accept="image/*" required>

        <input type="submit" name="submit" value="Add Product">
    </form>
</div>

</body>
</html>
