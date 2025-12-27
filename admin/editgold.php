<?php
session_start();
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsignin.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: managegold.php");
    exit();
}

$id = intval($_GET['id']);

$query = "SELECT * FROM products WHERE id=$id AND category='gold'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Product not found.";
    exit();
}

$product = mysqli_fetch_assoc($result);

// Allowed karat values
$allowed_karats = [10, 14, 18, 22, 24];

// form submission
if (isset($_POST['update'])) {
    // Basic sanitization
    $name  = mysqli_real_escape_string($conn, trim($_POST['name']));
    $price = mysqli_real_escape_string($conn, trim($_POST['price']));

    // karat and grams validation
    $karat = isset($_POST['karat']) ? intval($_POST['karat']) : null;
    if (!in_array($karat, $allowed_karats, true)) {
        $karat = 24; // fallback
    }

    $grams = isset($_POST['grams']) ? floatval($_POST['grams']) : 0.0;
    if ($grams < 0) {
        $grams = 0.0;
    }
    // normalize grams to 3 decimal places for storage
    $grams = number_format($grams, 3, '.', '');

    // Image handling
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $image = basename($_FILES['image']['name']);
        $tmp_name = $_FILES['image']['tmp_name'];
        $upload_dir = __DIR__ . "/img/";
        // ensure upload dir exists (best-effort)
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        move_uploaded_file($tmp_name, $upload_dir . $image);
    } else {
        $image = $product['image'];
    }

    // Update query (escaping applied)
    $update_sql = "
      UPDATE products
      SET name = '$name',
          price = '$price',
          image = '$image',
          karat = " . intval($karat) . ",
          grams = " . floatval($grams) . "
      WHERE id = $id AND category = 'gold'
    ";

    mysqli_query($conn, $update_sql);

    header("Location: managegold.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Gold Product</title>
<style>
body { font-family: sans-serif; padding: 20px; background:#f7f7f7; }
form { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); max-width: 440px; margin:auto; }
input[type=text], input[type=number], input[type=file], select {
    width: 100%; padding: 8px; margin: 8px 0; border: 1px solid #ddd; border-radius:4px;
}
input[type=submit] { background: #9A0162; color: #fff; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width:100%; }
input[type=submit]:hover { background: #7a014f; }
label { font-weight: bold; display:block; margin-top:8px; }
.current-image { margin-top:8px; }
.current-image img { border-radius:4px; border:1px solid #eee; display:block; margin-top:6px; }
.note { font-size:0.9rem; color:#666; margin-top:6px; }
</style>
</head>
<body>

<h2 style="text-align:center; color:#9A0162;">Edit Gold Product</h2>

<form method="POST" enctype="multipart/form-data">
    <label for="name">Name</label>
    <input id="name" type="text" name="name" value="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>" required>

    <label for="price">Price (₹)</label>
    <input id="price" type="number" name="price" step="0.01" value="<?php echo htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8'); ?>" required>

    <label for="karat">Karat</label>
    <select id="karat" name="karat" required>
        <?php
        foreach ($allowed_karats as $k) {
            $sel = ((int)$product['karat'] === $k) ? 'selected' : '';
            echo "<option value=\"{$k}\" {$sel}>{$k}K</option>";
        }
        ?>
    </select>

    <label for="grams">Weight (grams)</label>
    <input id="grams" type="number" name="grams" step="0.001" value="<?php echo number_format((float)$product['grams'], 3, '.', ''); ?>" required>
    <p class="note">Enter weight in grams (e.g. 3.250). Pure gold will be calculated on the product page.</p>

    <label for="image">Image (leave empty to keep current)</label>
    <input id="image" type="file" name="image" accept="image/*">
    <div class="current-image">
        <span class="note">Current Image:</span>
        <img src="img/<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>" width="120" alt="current image">
    </div>

    <input type="submit" name="update" value="Update Product">
</form>

</body>
</html>
