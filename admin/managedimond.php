<?php
session_start();
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsingin.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM products WHERE id=$delete_id AND category='diamond'");
    header("Location: managedimond.php");
    exit();
}

$query = "SELECT * FROM products WHERE category='diamond'";
$result = mysqli_query($conn, $query);

// helper: resolve image URL for admin page
function resolve_admin_image_src($imageName) {
    $imageName = basename($imageName);

    // 1) Prefer the canonical img folder at project root: /img/<name>
    $docRootCandidate = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/img/' . $imageName;
    if ($imageName && file_exists($docRootCandidate)) {
        return '/img/' . rawurlencode($imageName);
    }

    // 2) admin local img/ (if images were uploaded relative to admin/)
    $adminLocal = __DIR__ . '/img/' . $imageName;
    if ($imageName && file_exists($adminLocal)) {
        return 'img/' . rawurlencode($imageName);
    }

    // 3) project ../img/
    $upOne = __DIR__ . '/../img/' . $imageName;
    if ($imageName && file_exists($upOne)) {
        return '../img/' . rawurlencode($imageName);
    }

    // 4) fallback placeholder
    return '/img/placeholder.jpg';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Diamond Products</title>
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
                    <th>Price (₹)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)):
                        $id = (int)$row['id'];
                        $image = htmlspecialchars($row['image'] ?? '', ENT_QUOTES, 'UTF-8');
                        $name = htmlspecialchars($row['name'] ?? '', ENT_QUOTES, 'UTF-8');
                        $carat = isset($row['carat']) ? (float)$row['carat'] : 0.0;
                        $cut = htmlspecialchars($row['cut'] ?? '-', ENT_QUOTES, 'UTF-8');
                        $color = htmlspecialchars($row['color'] ?? '-', ENT_QUOTES, 'UTF-8');
                        $clarity = htmlspecialchars($row['clarity'] ?? '-', ENT_QUOTES, 'UTF-8');
                        $price_per_ct = isset($row['price_per_carat']) && $row['price_per_carat'] !== null ? number_format((float)$row['price_per_carat'], 2) : '-';
                        $price = isset($row['price']) ? number_format((float)$row['price'], 2) : '-';

                        $imgSrc = resolve_admin_image_src($image);
                    ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><img src="<?php echo $imgSrc; ?>" alt="<?php echo $name; ?>" class="product-thumb"></td>
                        <td><?php echo $name; ?></td>
                        <td><?php echo number_format($carat, 3); ?> ct</td>
                        <td><?php echo $cut; ?></td>
                        <td><?php echo $color; ?></td>
                        <td><?php echo $clarity; ?></td>
                        <td><?php echo ($price_per_ct !== '-') ? '₹' . $price_per_ct : '-'; ?></td>
                        <td><?php echo ($price !== '-') ? '₹' . $price : '-'; ?></td>
                        <td>
                            <a href="editdimond.php?id=<?php echo $id; ?>" class="btn">Edit</a>
                            <a href="managedimond.php?delete_id=<?php echo $id; ?>" class="btn" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="10">No Diamond products available.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="adddimond.php" class="btn add-btn">Add Product</a>
    </div>
</div>

</body>
</html>
