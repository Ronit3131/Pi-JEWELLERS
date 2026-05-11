<?php
require_once('admin_auth.php');
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsignin.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: managegold.php");
    exit();
}

$id = intval($_GET['id']);

$query = "SELECT * FROM products WHERE id=$id AND category='gold'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Product not found.";
    exit();
}

$product = mysqli_fetch_assoc($result);

$allowed_karats = [10,14,18,22,24];

if (isset($_POST['update'])) {

    $name = mysqli_real_escape_string($conn, trim($_POST['name']));

    $karat = intval($_POST['karat']);
    if(!in_array($karat,$allowed_karats)){
        $karat = 24;
    }

    $grams = floatval($_POST['grams']);
    if($grams < 0){
        $grams = 0;
    }

    $grams = number_format($grams,3,'.','');

    // Image upload
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){

        $image = basename($_FILES['image']['name']);
        $tmp = $_FILES['image']['tmp_name'];

        $upload_dir = "../img/";

        move_uploaded_file($tmp,$upload_dir.$image);

    } else {

        $image = $product['image'];

    }

    $update_sql = "
        UPDATE products 
        SET name='$name',
            image='$image',
            karat='$karat',
            grams='$grams'
        WHERE id=$id AND category='gold'
    ";

    mysqli_query($conn,$update_sql);

    header("Location: managegold.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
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
<title>Edit Gold Product</title>

<style>

body{
font-family:sans-serif;
padding:20px;
background:#f7f7f7;
}

form{
background:#fff;
padding:20px;
border-radius:8px;
box-shadow:0 2px 6px rgba(0,0,0,0.1);
max-width:440px;
margin:auto;
}

input,select{
width:100%;
padding:8px;
margin:8px 0;
border:1px solid #ddd;
border-radius:4px;
}

input[type=submit]{
background:#9A0162;
color:#fff;
padding:10px;
border:none;
border-radius:4px;
cursor:pointer;
width:100%;
}

input[type=submit]:hover{
background:#7a014f;
}

label{
font-weight:bold;
}

.current-image img{
border-radius:4px;
border:1px solid #eee;
margin-top:6px;
}

.note{
font-size:13px;
color:#666;
margin-top:6px;
}

</style>

</head>

<body>

<h2 style="text-align:center;color:#9A0162;">Edit Gold Product</h2>

<form method="POST" enctype="multipart/form-data">

<label>Name</label>
<input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

<label>Karat</label>
<select name="karat" required>

<?php
foreach($allowed_karats as $k){

$selected = ($product['karat']==$k) ? "selected" : "";

echo "<option value='$k' $selected>{$k}K</option>";

}
?>

</select>

<label>Weight (grams)</label>
<input type="number" name="grams" step="0.001"
value="<?php echo number_format($product['grams'],3,'.',''); ?>" required>

<p class="note">
Price is calculated automatically from live gold rate.
</p>

<label>Image (optional)</label>
<input type="file" name="image">

<div class="current-image">
Current Image:<br>
<img src="../img/<?php echo htmlspecialchars($product['image']); ?>" width="120">
</div>

<input type="submit" name="update" value="Update Product">

</form>

</body>
</html>
