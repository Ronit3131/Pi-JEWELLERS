<?php
require_once('admin_auth.php');
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsingin.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);

if (isset($_POST['submit'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $link = mysqli_real_escape_string($conn, $_POST['link']);

    // Image upload
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    if (!empty($image)) {
        $upload_dir = "../img/";
        move_uploaded_file($tmp_name, $upload_dir . basename($image));
        $query = "UPDATE index_collections SET name='$name', description='$description', image='$image', link='$link' WHERE id=$id";
    } else {
        // Update without image
        $query = "UPDATE index_collections SET name='$name', description='$description', link='$link' WHERE id=$id";
    }
    
    mysqli_query($conn, $query);

    header("Location: manageindex.php");
    exit();
}

$query = "SELECT * FROM index_collections WHERE id=$id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "Item not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<a href="manageindex.php" 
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
<title>Edit Index Collection</title>

<style>
body{
font-family:sans-serif;
background:#f4f4f4;
padding:20px;
}
.container{
background:#fff;
padding:20px;
border-radius:8px;
max-width:500px;
margin:auto;
box-shadow:0 2px 6px rgba(0,0,0,0.1);
}
h2{
color:#9A0162;
margin-bottom:15px;
text-align:center;
}
input{
width:100%;
padding:8px;
margin-bottom:12px;
border-radius:4px;
border:1px solid #ddd;
}
input[type="submit"]{
background:#9A0162;
color:#fff;
border:none;
padding:10px;
cursor:pointer;
border-radius:4px;
width:100%;
}
input[type="submit"]:hover{
background:#7a014f;
}
label{
font-weight:bold;
}
</style>

</head>

<body>

<div class="container">

<h2>Edit Index Collection</h2>

<form method="POST" enctype="multipart/form-data">

<label>Name</label>
<input type="text" name="name" required value="<?php echo htmlspecialchars($row['name']); ?>">

<label>Description (Offer)</label>
<input type="text" name="description" required value="<?php echo htmlspecialchars($row['description']); ?>">

<label>Link URL</label>
<input type="text" name="link" required value="<?php echo htmlspecialchars($row['link']); ?>">

<label>Current Image</label><br>
<img src="../img/<?php echo htmlspecialchars($row['image']); ?>" width="100" style="margin-bottom:10px;"><br>

<label>New Image (optional)</label>
<input type="file" name="image" accept="image/*">

<input type="submit" name="submit" value="Update Collection">

</form>

</div>

</body>
</html>
