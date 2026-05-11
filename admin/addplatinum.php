<?php
require_once('admin_auth.php');
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsignin.php");
    exit();
}

$errors = [];
$allowed_purity = [950,900,850];

if (isset($_POST['add'])) {

$name = trim($_POST['name'] ?? '');
$purity = isset($_POST['purity']) ? intval($_POST['purity']) : null;
$grams = isset($_POST['grams']) ? floatval($_POST['grams']) : 0;

if ($name == "") {
$errors[] = "Name is required";
}

if (!in_array($purity,$allowed_purity,true)) {
$errors[] = "Invalid purity selected";
}

if ($grams <= 0) {
$errors[] = "Weight must be greater than 0";
}

if (!isset($_FILES['image']) || $_FILES['image']['name']=="") {
$errors[] = "Please upload image";
}

if (empty($errors)) {

$image = basename($_FILES['image']['name']);
$tmp = $_FILES['image']['tmp_name'];

$upload_dir = __DIR__."/../img/";

if (!is_dir($upload_dir)) {
mkdir($upload_dir,0755,true);
}

move_uploaded_file($tmp,$upload_dir.$image);

$name_db = mysqli_real_escape_string($conn,$name);
$image_db = mysqli_real_escape_string($conn,$image);
$purity_db = intval($purity);
$grams_db = number_format($grams,3,'.','');

$sql = "INSERT INTO products
(name,image,category,purity,grams)
VALUES
('$name_db','$image_db','platinum',$purity_db,$grams_db)";

mysqli_query($conn,$sql);

header("Location: manageplatinum.php");
exit();
}
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<a href="manageplatinum.php" 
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
<title>Add Platinum Product</title>

<style>
body{font-family:sans-serif;padding:20px;background:#f7f7f7;}
.form-wrap{
background:#fff;
padding:20px;
border-radius:8px;
box-shadow:0 2px 6px rgba(0,0,0,0.1);
max-width:480px;
margin:30px auto;
}
.form-wrap h2{
color:#9A0162;
text-align:center;
margin-bottom:14px;
}
label{
display:block;
margin:8px 0 4px;
font-weight:600;
}
input,select{
width:100%;
padding:8px;
margin-bottom:10px;
border:1px solid #ddd;
border-radius:4px;
}
button{
background:#9A0162;
color:#fff;
padding:10px;
border:none;
border-radius:4px;
cursor:pointer;
width:100%;
font-weight:600;
}
button:hover{
background:#7a014f;
}
.error{
color:#b00020;
background:#fff6f6;
padding:8px;
border-radius:4px;
border:1px solid #f1c2c2;
margin-bottom:10px;
}
.note{
font-size:13px;
color:#555;
margin-top:6px;
}
</style>

</head>
<body>

<div class="form-wrap">

<h2>Add Platinum Product</h2>

<?php if(!empty($errors)): ?>
<div class="error">
<?php foreach($errors as $e){ echo "<div>$e</div>"; } ?>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<label>Name</label>
<input type="text" name="name" required>

<label>Purity</label>
<select name="purity" required>
<option value="950">Pt 950 (95%)</option>
<option value="900">Pt 900 (90%)</option>
<option value="850">Pt 850 (85%)</option>
</select>

<label>Weight (grams)</label>
<input type="number" name="grams" step="0.001" placeholder="Example: 3.250" required>

<label>Image</label>
<input type="file" name="image" accept="image/*" required>

<button type="submit" name="add">Add Product</button>

<p class="note">
Price is calculated automatically using live platinum rate.
</p>

</form>

</div>

</body>
</html>
