<?php
session_start();
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsignin.php");
    exit();
}


if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM cart WHERE id=$delete_id");
    header("Location: managecart.php");
    exit();
}

$query = "SELECT c.id, u.FirstName, u.LastName, p.name AS product_name, p.category, p.price, c.quantity
          FROM cart c
          JOIN users u ON c.user_id = u.id
          JOIN products p ON c.product_id = p.id
          ORDER BY c.id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Cart - Pi Jewellers Admin</title>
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
    <h2>Cart Items</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Product</th>
                <th>Category</th>
                <th>Price (₹)</th>
                <th>Quantity</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['FirstName'] . ' ' . $row['LastName']; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo ucfirst($row['category']); ?></td>
                    <td>₹<?php echo $row['price']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>
                        <a href="managecart.php?delete_id=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('Are you sure you want to remove this item?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">No items in cart.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
