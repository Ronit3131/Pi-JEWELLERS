<?php
require_once('admin_auth.php');
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsignin.php");
    exit();
}

/* DELETE SINGLE COLLECTION ITEM */
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM index_collections WHERE id=$delete_id");
    header("Location: manageindex.php");
    exit();
}

$query = "SELECT * FROM index_collections";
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
<title>Manage Index Page Collections</title>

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
.product-thumb { width: 120px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #eee; }
</style>

</head>

<body>

<div class="container">

<div class="section">

<h2>Index Collections Section</h2>

<table>

<thead>
<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Description / Offer</th>
<th>Link</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php if($result && mysqli_num_rows($result) > 0): ?>

<?php while($row = mysqli_fetch_assoc($result)):
$id = (int)$row['id'];
$image = htmlspecialchars($row['image'] ?? '');
$name = htmlspecialchars($row['name'] ?? '');
$description = htmlspecialchars($row['description'] ?? '');
$link = htmlspecialchars($row['link'] ?? '');

$imgSrc = resolve_admin_image_src($image);
?>

<tr>
<td><?php echo $id; ?></td>
<td><img src="<?php echo $imgSrc; ?>" class="product-thumb"></td>
<td><?php echo $name; ?></td>
<td><?php echo $description; ?></td>
<td><?php echo $link; ?></td>

<td>
<a href="editindex.php?id=<?php echo $id; ?>" class="btn">Edit</a>
<a href="manageindex.php?delete_id=<?php echo $id; ?>" class="btn" onclick="return confirm('Delete this collection item?')">Delete</a>
</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="6">No collections available for the Index page.</td>
</tr>

<?php endif; ?>

</tbody>

</table>

<br>

<a href="addindex.php" class="btn add-btn">
Add Collection
</a>

</div>

</div>

</body>
</html>
