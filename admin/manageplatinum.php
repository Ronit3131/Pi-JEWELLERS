<?php
session_start();
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsignin.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM products WHERE id=$delete_id AND category='platinum'");
    header("Location: manageplatinum.php");
    exit();
}

$query = "SELECT * FROM products WHERE category='platinum'";
$result = mysqli_query($conn, $query);

// helper: resolve image URL for admin page
function resolve_admin_image_src($imageName) {
    $imageName = basename($imageName);

    // 1) Prefer the canonical img folder at project root: /img/<name>
    $docRootCandidate = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/img/' . $imageName;
    if ($imageName && file_exists($docRootCandidate)) {
        return '/img/' . rawurlencode($imageName);
    }

    // 2) If admin file sits in admin/ and images were uploaded relative to admin,
    // check admin/img/<file> on filesystem (relative to this file's dir)
    $adminLocal = __DIR__ . '/img/' . $imageName;
    if ($imageName && file_exists($adminLocal)) {
        // From admin page, browser src should be 'img/<file>' (relative to admin/)
        return 'img/' . rawurlencode($imageName);
    }

    // 3) If images are in project root but server paths differ, check ../img
    $upOne = __DIR__ . '/../img/' . $imageName;
    if ($imageName && file_exists($upOne)) {
        // Admin page is one level deeper, so use ../img/<file> to reference
        return '../img/' . rawurlencode($imageName);
    }

    // 4) fallback placeholder (change path if you store placeholder elsewhere)
    return '/img/placeholder.jpg';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Platinum Products</title>
<style>
.container{
    padding: 20px;
}

h2{
    color: #9A0162;
    margin-bottom: 15px;
}

.section {
    background-color: white;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: left;
    vertical-align: middle;
}

table th {
    background-color: #9a0162;
    color: white;
}

.btn {
    padding: 6px 12px;
    color: white;
    background-color: #9a0162;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
}

.btn:hover {
    background-color: #7a014f;
}
.add-btn {
    display: inline-block;
    margin-top: 15px;
}

/* small image */
.product-thumb {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 4px;
    border: 1px solid #eee;
}
</style>
</head>
<body>

<div class="container">
    <div class="section">
        <h2>Platinum Products Section</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price (₹)</th>
                    <th>Purity</th>
                    <th>Weight (g)</th>
                    <th>Pure (g)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result && mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): 
                        $id = (int)$row['id'];
                        $image = htmlspecialchars($row['image'] ?? '', ENT_QUOTES, 'UTF-8');
                        $name = htmlspecialchars($row['name'] ?? '', ENT_QUOTES, 'UTF-8');
                        $price = isset($row['price']) ? number_format((float)$row['price'], 2) : '0.00';
                        $purity = isset($row['purity']) && in_array((int)$row['purity'], [950,900,850], true) ? (int)$row['purity'] : null;
                        $grams = isset($row['grams']) ? (float)$row['grams'] : 0.0;
                        $pureGrams = ($purity !== null) ? $grams * ($purity / 1000.0) : 0.0;
                        // resolve image for admin
                        $imgSrc = resolve_admin_image_src($image);
                    ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><img src="<?php echo $imgSrc; ?>" alt="<?php echo $name; ?>" class="product-thumb"></td>
                        <td><?php echo $name; ?></td>
                        <td>₹<?php echo $price; ?></td>
                        <td><?php echo ($purity !== null) ? 'Pt ' . $purity : '-'; ?></td>
                        <td><?php echo number_format($grams, 3); ?></td>
                        <td><?php echo ($purity !== null) ? number_format($pureGrams, 3) : '-'; ?></td>
                        <td>
                            <a href="editplatinum.php?id=<?php echo $id; ?>" class="btn">Edit</a>
                            <a href="manageplatinum.php?delete_id=<?php echo $id; ?>" class="btn" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8">No Platinum products available.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="addplatinum.php" class="btn add-btn">Add Product</a>
    </div>
</div>

</body>
</html>
