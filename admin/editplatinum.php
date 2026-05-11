<?php
require_once('admin_auth.php');
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsignin.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manageplatinum.php");
    exit();
}

$id = intval($_GET['id']);

$query = "SELECT * FROM products WHERE id=$id AND category='platinum'";
$result = mysqli_query($conn,$query);

if(!$result || mysqli_num_rows($result)==0){
    echo "Product not found";
    exit();
}

$product = mysqli_fetch_assoc($result);

$allowed_purity = [950,900,850];
$errors = [];

if(isset($_POST['update'])){

$name = trim($_POST['name']);
$purity = intval($_POST['purity']);
$grams = floatval($_POST['grams']);

if($name==""){
$errors[]="Name is required";
}

if(!in_array($purity,$allowed_purity)){
$errors[]="Invalid purity selected";
}

if($grams<=0){
$errors[]="Weight must be greater than 0";
}

if(isset($_FILES['image']) && $_FILES['image']['name']!=""){

$image = basename($_FILES['image']['name']);
$tmp = $_FILES['image']['tmp_name'];

$upload_dir = __DIR__."/../img/";

if(!is_dir($upload_dir)){
mkdir($upload_dir,0755,true);
}

move_uploaded_file($tmp,$upload_dir.$image);

}else{

$image = $product['image'];

}

if(empty($errors)){

$name_db = mysqli_real_escape_string($conn,$name);
$image_db = mysqli_real_escape_string($conn,$image);

$purity_db = intval($purity);
$grams_db = number_format($grams,3,'.','');

$sql = "UPDATE products
SET name='$name_db',
image='$image_db',
purity='$purity_db',
grams='$grams_db'
WHERE id=$id AND category='platinum'";

mysqli_query($conn,$sql);

header("Location: manageplatinum.php");
exit();
}
}

function resolve_admin_image_src($imageName){

$imageName = basename($imageName);

$docRootCandidate = rtrim($_SERVER['DOCUMENT_ROOT'],'/\\').'/img/'.$imageName;
if($imageName && file_exists($docRootCandidate)){
return '/img/'.rawurlencode($imageName);
}

$adminLocal = __DIR__.'/img/'.$imageName;
if($imageName && file_exists($adminLocal)){
return 'img/'.rawurlencode($imageName);
}

$upOne = __DIR__.'/../img/'.$imageName;
if($imageName && file_exists($upOne)){
return '../img/'.rawurlencode($imageName);
}

return '/img/placeholder.jpg';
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
<title>Edit Platinum Product</title>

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
max-width:480px;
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
font-weight:600;
}

input[type=submit]:hover{
background:#7a014f;
}

label{
font-weight:600;
}

.current-image img{
margin-top:6px;
border:1px solid #eee;
border-radius:4px;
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
}

</style>

</head>

<body>

<h2 style="text-align:center;color:#9A0162;">
Edit Platinum Product
</h2>

<?php if(!empty($errors)): ?>
<div class="error" style="max-width:480px;margin:10px auto;">
<?php foreach($errors as $e){ echo "<div>$e</div>"; } ?>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<label>Name</label>
<input type="text" name="name"
value="<?php echo htmlspecialchars($product['name']); ?>"
required>

<label>Purity</label>
<select name="purity">

<?php foreach($allowed_purity as $p):

$selected = ($product['purity']==$p) ? "selected":"";

?>

<option value="<?php echo $p ?>" <?php echo $selected ?>>
Pt <?php echo $p ?>
</option>

<?php endforeach; ?>

</select>

<label>Weight (grams)</label>
<input type="number" name="grams" step="0.001"
value="<?php echo number_format($product['grams'],3,'.',''); ?>"
required>

<p class="note">
Price is calculated automatically using live platinum rate.
</p>

<label>Image</label>
<input type="file" name="image">

<div class="current-image">
Current Image<br>
<img src="<?php echo resolve_admin_image_src($product['image']); ?>" width="120">
</div>

<input type="submit" name="update" value="Update Product">

</form>

</body>
</html>
