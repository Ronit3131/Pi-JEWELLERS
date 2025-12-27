<?php
session_start();
include(__DIR__ . "/../includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsignin.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manageplatinum.php");
    exit();
}

$id = intval($_GET['id']);

// fetch product
$query = "SELECT * FROM products WHERE id=$id AND category='platinum'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Product not found.";
    exit();
}

$product = mysqli_fetch_assoc($result);

// allowed purity values
$allowed_purity = [950, 900, 850];
$errors = [];

if (isset($_POST['update'])) {
    // sanitize inputs
    $name  = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $purity = isset($_POST['purity']) ? intval($_POST['purity']) : null;
    $grams = isset($_POST['grams']) ? floatval($_POST['grams']) : 0.0;

    if ($name === '') {
        $errors[] = "Name is required.";
    }

    if ($price === '' || !is_numeric($price) || floatval($price) < 0) {
        $errors[] = "Please enter a valid price.";
    }

    if (!in_array($purity, $allowed_purity, true)) {
        $errors[] = "Please select a valid purity value.";
    }

    if ($grams <= 0) {
        $errors[] = "Weight (grams) must be greater than 0.";
    }

    // image handling (optional)
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $image_name = basename($_FILES['image']['name']);
        $tmp_name = $_FILES['image']['tmp_name'];

        // basic mime check (optional but helpful)
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $tmp_name);
        finfo_close($finfo);
        if (!in_array($mime, $allowed_types, true)) {
            $errors[] = "Unsupported image type. Use JPG, PNG, GIF or WEBP.";
        }
    } else {
        // keep existing image
        $image_name = $product['image'];
    }

    if (empty($errors)) {
        // normalize values for DB
        $name_db = mysqli_real_escape_string($conn, $name);
        $price_db = mysqli_real_escape_string($conn, number_format((float)$price, 2, '.', ''));
        $purity_db = intval($purity);
        $grams_db = number_format($grams, 3, '.', '');

        // If a new image was uploaded, move it to canonical /img/ folder
        if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
            $upload_dir = __DIR__ . "/../img/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $target = $upload_dir . $image_name;
            if (!move_uploaded_file($tmp_name, $target)) {
                $errors[] = "Failed to move uploaded image. Check folder permissions.";
            }
        }

        // perform update if still no errors
        if (empty($errors)) {
            $image_db = mysqli_real_escape_string($conn, $image_name);

            $update_sql = "
                UPDATE products SET
                    name = '$name_db',
                    price = '$price_db',
                    image = '$image_db',
                    purity = $purity_db,
                    grams = $grams_db
                WHERE id = $id AND category = 'platinum'
            ";

            if (!mysqli_query($conn, $update_sql)) {
                $errors[] = "Database error: " . mysqli_error($conn);
            } else {
                header("Location: manageplatinum.php");
                exit();
            }
        }
    }
}

// helper to resolve admin image src for display (tries various locations)
function resolve_admin_image_src($imageName) {
    $imageName = basename($imageName);

    // 1) doc-root /img/
    $docRootCandidate = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/img/' . $imageName;
    if ($imageName && file_exists($docRootCandidate)) {
        return '/img/' . rawurlencode($imageName);
    }

    // 2) admin/img/
    $adminLocal = __DIR__ . '/img/' . $imageName;
    if ($imageName && file_exists($adminLocal)) {
        return 'img/' . rawurlencode($imageName);
    }

    // 3) project ../img/
    $upOne = __DIR__ . '/../img/' . $imageName;
    if ($imageName && file_exists($upOne)) {
        return '../img/' . rawurlencode($imageName);
    }

    // fallback placeholder
    return '/img/placeholder.jpg';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Platinum Product</title>
<style>
body { font-family:sans-serif; padding:20px; background:#f7f7f7; }
form { background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); max-width:480px; margin:auto; }
input[type=text], input[type=number], input[type=file], select {
    width:100%; padding:8px; margin:8px 0; border:1px solid #ddd; border-radius:4px; box-sizing:border-box;
}
input[type=submit] { background:#9A0162; color:#fff; padding:10px 15px; border:none; border-radius:4px; cursor:pointer; width:100%; font-weight:600; }
input[type=submit]:hover { background:#7a014f; }
label { font-weight:600; display:block; margin-top:8px; }
.current-image img { margin-top:6px; border:1px solid #eee; border-radius:4px; }
.error { color:#b00020; margin-bottom:10px; background:#fff6f6; padding:8px; border-radius:4px; border:1px solid #f1c2c2; }
.note { font-size:0.9rem; color:#555; margin-top:6px; }
</style>
</head>
<body>

<h2 style="text-align:center; color:#9A0162;">Edit Platinum Product</h2>

<?php if (!empty($errors)): ?>
    <div class="error" style="max-width:480px;margin:10px auto;">
        <?php foreach ($errors as $e): ?>
            <div><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" novalidate>
    <label for="name">Name</label>
    <input id="name" type="text" name="name" value="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>" required>

    <label for="price">Price (₹)</label>
    <input id="price" type="number" name="price" step="0.01" value="<?php echo htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8'); ?>" required>

    <label for="purity">Purity</label>
    <select id="purity" name="purity" required>
        <?php foreach ($allowed_purity as $p): 
            $sel = ((int)$product['purity'] === $p) ? 'selected' : '';
        ?>
            <option value="<?php echo $p; ?>" <?php echo $sel; ?>>Pt <?php echo $p; ?> (<?php echo ($p/10); ?>%)</option>
        <?php endforeach; ?>
    </select>

    <label for="grams">Weight (grams)</label>
    <input id="grams" type="number" name="grams" step="0.001" value="<?php echo number_format((float)$product['grams'], 3, '.', ''); ?>" required>
    <p class="note">Enter weight in grams (e.g. 3.250). Pure platinum will be shown on the public product page.</p>

    <label for="image">Image (leave empty to keep current)</label>
    <input id="image" type="file" name="image" accept="image/*">
    <div class="current-image" style="max-width:480px;margin-top:8px;">
        <span class="note">Current Image:</span><br>
        <img src="<?php echo resolve_admin_image_src($product['image'] ?? ''); ?>" width="120" alt="Current image">
    </div>

    <input type="submit" name="update" value="Update Product">
</form>

</body>
</html>
