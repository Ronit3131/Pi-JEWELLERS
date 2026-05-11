<?php
require_once('admin_auth.php');
include(__DIR__ . "/../includes/db.php");

include(__DIR__ . "/../includes/pricing.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsingin.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM wishlist WHERE id=$delete_id");
    header("Location: managewishlist.php");
    exit();
}

$query = "SELECT w.id, u.FirstName, u.LastName, u.email, w.added_on, p.*
          FROM wishlist w
          JOIN users u ON w.user_id = u.id
          JOIN products p ON w.product_id = p.id
          ORDER BY w.added_on DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Wishlist - Pi Jewellers Admin</title>
<style>
body {
    font-family: 'Lucida Sans', Geneva, Verdana, sans-serif;
    background-color: #f4f4f4;
    padding: 20px;
}
h2 {
    color: #9A0162;
    margin-bottom: 15px;
}
.section {
    background-color: white;
    padding: 20px;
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
}
table th {
    background-color: #9A0162;
    color: white;
}
.btn {
    padding: 6px 12px;
    color: white;
    background-color: #9A0162;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
}
.btn:hover {
    background-color: #7a014f;
}
</style>
</head>
<body>

<div class="section">
    <h2>Wishlist Items</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Email</th>
                <th>Product</th>
                <th>Image</th>
                <th>Category</th>
                <th>Price (₹)</th>
                <th>Added On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result && mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): 
                    $price = 0;
                    if(isset($row['price'])) $price = $row['price'];
                    
                    if($row['category']=="gold"){
                        if (function_exists('getGoldLivePrice')) {
                            $price = getGoldLivePrice($conn,$row['grams'],$row['karat']);
                        }
                    } elseif($row['category']=="platinum"){
                        if (function_exists('getPlatinumLivePrice')) {
                            $price = getPlatinumLivePrice($conn,$row['grams'],$row['purity']);
                        }
                    } elseif($row['category']=="diamond"){
                        $ppc = 0;
                        $rateQ = $conn->prepare("SELECT price_per_carat FROM diamond_rates WHERE cut=? AND color=? AND clarity=? LIMIT 1");
                        if($rateQ){
                            $rateQ->bind_param("sss",$row['cut'],$row['color'],$row['clarity']);
                            $rateQ->execute();
                            $res = $rateQ->get_result();
                            if($res->num_rows > 0) $ppc = (float)$res->fetch_assoc()['price_per_carat'];
                        }
                        $price = (isset($row['carat']) ? $row['carat'] : 0) * $ppc;
                    }
                ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['FirstName'] . ' ' . $row['LastName']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo isset($row['name']) ? $row['name'] : $row['product_name']; ?></td>
                    <td>
                        <?php $img = !empty($row['image']) ? $row['image'] : 'placeholder.jpg'; ?>
                        <img src="../img/<?php echo htmlspecialchars($img); ?>" width="50" height="50" style="object-fit:cover; border-radius:4px;" alt="Product">
                    </td>
                    <td><?php echo ucfirst($row['category']); ?></td>
                    <td>₹<?php echo number_format($price,2); ?></td>
                    <td><?php echo $row['added_on']; ?></td>
                    <td>
                        <a href="managewishlist.php?delete_id=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('Remove this from user\'s wishlist?');">Remove</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="9">No items in wishlist.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
