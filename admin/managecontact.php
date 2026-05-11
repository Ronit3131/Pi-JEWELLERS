<?php
require_once('admin_auth.php');
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsignin.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id=$delete_id");
    header("Location: managecontact.php");
    exit();
}


$query = "SELECT * FROM contact_messages ORDER BY id DESC";
$result = mysqli_query($conn, $query);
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
<title>Manage Contacts - Pi Jewellers Admin</title>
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
    <h2>Contact Messages</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Sent On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['message']; ?></td>
                    <td><?php echo $row['sent_on']; ?></td>
                    <td>
                        <a href="managecontact.php?delete_id=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('Are you sure you want to delete this contact?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No contacts found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
