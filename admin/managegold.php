<?php
require_once('admin_auth.php');
include(__DIR__ . "/../includes/db.php");
include("../includes/pricing.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsignin.php");
    exit();
}

/* DELETE SINGLE PRODUCT */
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM products WHERE id=$delete_id AND category='gold'");
    header("Location: managegold.php");
    exit();
}

/* DELETE ALL GOLD PRODUCTS */
if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE FROM products WHERE category='gold'");
    header("Location: managegold.php");
    exit();
}

$query = "SELECT * FROM products WHERE category='gold'";
$result = mysqli_query($conn, $query);


/* Image helper */
function resolve_admin_image_src($imageName) {

$imageName = basename($imageName);

$docRootCandidate = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/img/' . $imageName;
if ($imageName && file_exists($docRootCandidate)) {
return '/img/' . rawurlencode($imageName);
}

$adminLocal = __DIR__ . '/img/' . $imageName;
if ($imageName && file_exists($adminLocal)) {
return 'img/' . rawurlencode($imageName);
}

$upOne = __DIR__ . '/../img/' . $imageName;
if ($imageName && file_exists($upOne)) {
return '../img/' . rawurlencode($imageName);
}

return '/img/placeholder.jpg';
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<a href="admindashboard.php" 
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
← Back to Dashboard
</a>
<title>Manage Gold Products</title>

<style>
.container{ padding: 20px; }
h2{ color: #9A0162; margin-bottom: 15px; }
.section { background-color: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
table { width: 100%; border-collapse: collapse; }
table th, table td { padding: 10px; border: 1px solid #ddd; text-align: left; vertical-align: middle; }
table th { background-color: #9a0162; color: white; }
.btn { padding: 6px 12px; color: white; background-color: #9a0162; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 14px; display: inline-block; }
.btn:hover { background-color: #7a014f; }
.add-btn { display: inline-block; margin-top: 15px; }
.delete-all { background:#c0392b; }
.delete-all:hover { background:#962d22; }
.product-thumb { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #eee; }
</style>

</head>

<body>

<div class="container">

<div class="section">

<h2>Gold Products Section</h2>

<table>

<thead>
<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Price (₹)</th>
<th>Karat</th>
<th>Weight (g)</th>
<th>Pure (g)</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php if($result && mysqli_num_rows($result) > 0): ?>

<?php while($row = mysqli_fetch_assoc($result)):

$id = (int)$row['id'];
$image = htmlspecialchars($row['image'] ?? '');
$name = htmlspecialchars($row['name'] ?? '');
$grams = isset($row['grams']) ? (float)$row['grams'] : 0.0;
$karat = isset($row['karat']) ? (int)$row['karat'] : 24;

$price = getGoldLivePrice($conn,$grams,$karat);
$price = number_format($price,2);

$pureGrams = $grams * ($karat / 24);

$imgSrc = resolve_admin_image_src($image);

?>

<tr>

<td><?php echo $id; ?></td>

<td>
<img src="<?php echo $imgSrc; ?>" class="product-thumb">
</td>

<td><?php echo $name; ?></td>

<td>₹<?php echo $price; ?></td>

<td><?php echo $karat; ?>K</td>

<td><?php echo number_format($grams,3); ?></td>

<td><?php echo number_format($pureGrams,3); ?></td>

<td>

<a href="editgold.php?id=<?php echo $id; ?>" class="btn">
Edit
</a>

<a href="managegold.php?delete_id=<?php echo $id; ?>" 
class="btn"
onclick="return confirm('Delete this product?')">
Delete
</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="8">No Gold products available.</td>
</tr>

<?php endif; ?>

</tbody>

</table>


<br>

<a href="addgold.php" class="btn add-btn">
Add Product
</a>

<a href="managegold.php?delete_all=1"
class="btn delete-all"
onclick="return confirm('Delete ALL gold products?')">
Delete All
</a>

</div>

</div>

</body>
</html>
