<?php
session_start();
require("../includes/db.php");

// ✅ CHECK ADMIN LOGIN
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// DELETE USER
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    mysqli_query($conn, "DELETE FROM users WHERE id = $id");

    header("Location: manage_users.php");
    exit();
}

// SEARCH
$search = $_GET['search'] ?? '';

$query = "SELECT * FROM users";

if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $query .= " WHERE FirstName LIKE '%$search%' OR email LIKE '%$search%'";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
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
    <title>Manage Users</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #9A0162;
            color: white;
        }

        a.delete {
            color: red;
            text-decoration: none;
        }

        .search-box {
            margin-bottom: 15px;
        }

        input {
            padding: 8px;
            width: 250px;
        }

        button {
            padding: 8px 15px;
            background: #9A0162;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<h2>Manage Users</h2>

<form method="GET" class="search-box">
    <input type="text" name="search" placeholder="Search name/email">
    <button type="submit">Search</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Country</th>
        <th>State</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['FirstName'] . " " . $row['LastName'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['PhoneNumber'] ?></td>
            <td><?= $row['country'] ?></td>
            <td><?= $row['state'] ?></td>
            <td>
                <a class="delete" href="?delete=<?= $row['id'] ?>" 
                   onclick="return confirm('Delete this user?')">
                   Delete
                </a>
            </td>
        </tr>
    <?php } ?>

</table>

</body>
</html>