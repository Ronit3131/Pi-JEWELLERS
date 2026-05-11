<?php
require_once('admin_auth.php');
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsingin.php");
    exit();
}

/* DELETE SINGLE PRODUCT */
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM products WHERE id=$delete_id AND category='diamond'");
    header("Location: managedimond.php");
    exit();
}

/* DELETE ALL DIAMONDS */
if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE FROM products WHERE category='diamond'");
    header("Location: managedimond.php");
    exit();
}

$query = "SELECT * FROM products WHERE category='diamond'";
$result = mysqli_query($conn, $query);

/* IMAGE PATH HELPER */
function resolve_admin_image_src($imageName) {

    $imageName = basename($imageName);

    $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/img/' . $imageName;
    if ($imageName && file_exists($docRoot)) {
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
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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
<title>Manage Diamond Products</title>

<style>

.container{
    padding:20px;
}

h2{
    color:#9A0162;
    margin-bottom:15px;
}

.section{
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 6px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

table th, table td{
    padding:10px;
    border:1px solid #ddd;
}

table th{
    background:#9a0162;
    color:white;
}

.product-thumb{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:5px;
}

/* BUTTONS */

.btn{
    padding:6px 12px;
    border:none;
    border-radius:4px;
    text-decoration:none;
    font-size:14px;
    cursor:pointer;
    color:white;
}

.edit-btn{
    background:#9a0162;
}

.edit-btn:hover{
    background:#7a014f;
}

.delete-btn{
    background:#e53935;
}

.delete-btn:hover{
    background:#c62828;
}

.add-btn{
    margin-top:15px;
    display:inline-block;
    background:#9a0162;
}

.delete-all-btn{
    margin-top:15px;
    display:inline-block;
    background:#e53935;
}

</style>

</head>

<body>

<div class="container">

<div class="section">

<h2>Diamond Products Section</h2>

<table>

<thead>
<tr>

<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Carat</th>
<th>Cut</th>
<th>Color</th>
<th>Clarity</th>
<th>Price / ct</th>
<th>Total Price</th>
<th>Actions</th>

</tr>
</thead>

<tbody>

<?php if ($result && mysqli_num_rows($result) > 0): ?>

<?php while ($row = mysqli_fetch_assoc($result)):

$id = (int)$row['id'];
$name = htmlspecialchars($row['name']);

$image = $row['image'] ?? '';
$imgSrc = resolve_admin_image_src($image);

$carat = isset($row['carat']) ? (float)$row['carat'] : 0;

$cut = htmlspecialchars($row['cut'] ?? '-');
$color = htmlspecialchars($row['color'] ?? '-');
$clarity = htmlspecialchars($row['clarity'] ?? '-');

/* LIVE PRICE CALCULATION */

// GET LIVE DIAMOND PRICE FROM diamond_rates TABLE

$rate_query = mysqli_query($conn, "
    SELECT price_per_carat 
    FROM diamond_rates 
    WHERE cut='{$row['cut']}' 
    AND color='{$row['color']}' 
    AND clarity='{$row['clarity']}'
    LIMIT 1
");

$rate_row = mysqli_fetch_assoc($rate_query);

$price_per_ct_value = $rate_row['price_per_carat'] ?? 0;

// FORMAT
$price_per_ct = $price_per_ct_value > 0 
    ? number_format($price_per_ct_value,2) 
    : '-';

// TOTAL PRICE
$total_price_value = $carat * $price_per_ct_value;

$total_price = $total_price_value > 0 
    ? number_format($total_price_value,2) 
    : '-';

$price_per_ct = $price_per_ct_value > 0
    ? number_format($price_per_ct_value,2)
    : '-';

$total_price_value = $carat * $price_per_ct_value;

$total_price = $total_price_value > 0
    ? number_format($total_price_value,2)
    : '-';

?>

<tr>

<td><?php echo $id; ?></td>

<td>
<img src="<?php echo $imgSrc; ?>" class="product-thumb">
</td>

<td><?php echo $name; ?></td>

<td><?php echo number_format($carat,3); ?> ct</td>

<td><?php echo $cut; ?></td>

<td><?php echo $color; ?></td>

<td><?php echo $clarity; ?></td>

<td><?php echo ($price_per_ct!='-') ? "₹".$price_per_ct : "-"; ?></td>

<td><?php echo ($total_price!='-') ? "₹".$total_price : "-"; ?></td>

<td>

<a href="editdimond.php?id=<?php echo $id; ?>" class="btn edit-btn">
Edit
</a>

<a href="managedimond.php?delete_id=<?php echo $id; ?>"
class="btn delete-btn"
onclick="return confirm('Delete this diamond product?');">
Delete
</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="10">No Diamond products available.</td>
</tr>

<?php endif; ?>

</tbody>

</table>

<br>

<a href="adddimond.php" class="btn add-btn">
Add Product
</a>

<a href="managedimond.php?delete_all=1"
class="btn delete-all-btn"
onclick="return confirm('Delete ALL diamond products?');">
Delete All
</a>

</div>

</div>

</body>
</html>
