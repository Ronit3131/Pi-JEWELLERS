<?php
session_start();
include(__DIR__ . "/../includes/db.php");

// Restrict access
if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsignin.php");
    exit();
}

$errors = [];
$allowed_purity = [950, 900, 850]; // allowed values for platinum purity

if (isset($_POST['add'])) {
    // Validate and sanitize
    $name  = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $purity = isset($_POST['purity']) ? intval($_POST['purity']) : null;
    $grams = isset($_POST['grams']) ? floatval($_POST['grams']) : 0.0;

    if ($name === '') {
        $errors[] = "Name is required.";
    }

    if ($price === '' || !is_numeric($price) || floatval($price) < 0) {
        $errors[] = "Valid price is required.";
    }

    if (!in_array($purity, $allowed_purity, true)) {
        $errors[] = "Please select a valid purity value.";
    }

    if ($grams <= 0) {
        $errors[] = "Weight (grams) must be greater than 0.";
    }

    // Image validation
    if (!isset($_FILES['image']) || $_FILES['image']['name'] === '') {
        $errors[] = "Please upload an image.";
    } else {
        // basic image file validation (optional)
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $allowed_types, true)) {
            $errors[] = "Unsupported image type. Use JPG, PNG, GIF or WEBP.";
        }
    }

    if (empty($errors)) {
        // Prepare values for storage
        $name_db  = mysqli_real_escape_string($conn, $name);
        $price_db = mysqli_real_escape_string($conn, number_format((float)$price, 2, '.', ''));
        $purity_db = intval($purity);
        $grams_db  = number_format($grams, 3, '.', '');

        // Handle image upload to canonical project /img/ folder
        $image_name = basename($_FILES['image']['name']);
        $tmp_name   = $_FILES['image']['tmp_name'];
        $upload_dir = __DIR__ . "/../img/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $target_path = $upload_dir . $image_name;

        // move uploaded file
        if (!move_uploaded_file($tmp_name, $target_path)) {
            $errors[] = "Failed to move uploaded image. Check folder permissions.";
        } else {
            // Insert into DB
            $image_db = mysqli_real_escape_string($conn, $image_name);

            $sql = "INSERT INTO products (name, price, image, category, purity, grams)
                    VALUES ('$name_db', '$price_db', '$image_db', 'platinum', $purity_db, $grams_db)";

            if (!mysqli_query($conn, $sql)) {
                $errors[] = "Database error: " . mysqli_error($conn);
                // optional: unlink($target_path); // rollback file save if you want
            } else {
                header("Location: manageplatinum.php");
                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Add Platinum Product</title>
<style>
body { font-family:sans-serif; padding:20px; background:#f7f7f7; }
.form-wrap { background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); max-width:480px; margin:30px auto; }
.form-wrap h2 { color:#9A0162; text-align:center; margin-bottom:14px; }
label { display:block; margin:8px 0 4px; font-weight:600; }
input[type=text], input[type=number], input[type=file], select {
    width:100%; padding:8px; margin-bottom:10px; border:1px solid #ddd; border-radius:4px;
    box-sizing:border-box;
}
button[type=submit] { background:#9A0162; color:#fff; padding:10px 15px; border:none; border-radius:4px; cursor:pointer; width:100%; font-weight:600; }
button[type=submit]:hover { background:#7a014f; }
.error { color:#b00020; margin-bottom:10px; background:#fff6f6; padding:8px; border-radius:4px; border:1px solid #f1c2c2; }
.note { font-size:0.9rem; color:#555; margin-top:6px; }
</style>
</head>
<body>

<div class="form-wrap">
    <h2>Add Platinum Product</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $e): ?>
                <div><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" novalidate>
        <label for="name">Name</label>
        <input id="name" name="name" type="text" required value="<?php echo isset($name) ? htmlspecialchars($name, ENT_QUOTES, 'UTF-8') : ''; ?>">

        <label for="price">Price (₹)</label>
        <input id="price" name="price" type="number" step="0.01" required value="<?php echo isset($price) ? htmlspecialchars($price, ENT_QUOTES, 'UTF-8') : ''; ?>">

        <label for="purity">Purity</label>
        <select id="purity" name="purity" required>
            <option value="950" <?php echo (isset($purity) && intval($purity) === 950) ? 'selected' : ''; ?>>Pt 950 (95%)</option>
            <option value="900" <?php echo (isset($purity) && intval($purity) === 900) ? 'selected' : ''; ?>>Pt 900 (90%)</option>
            <option value="850" <?php echo (isset($purity) && intval($purity) === 850) ? 'selected' : ''; ?>>Pt 850 (85%)</option>
        </select>

        <label for="grams">Weight (grams)</label>
        <input id="grams" name="grams" type="number" step="0.001" placeholder="e.g. 3.250" required value="<?php echo isset($grams) ? htmlspecialchars($grams, ENT_QUOTES, 'UTF-8') : ''; ?>">

        <label for="image">Image</label>
        <input id="image" name="image" type="file" accept="image/*" required>

        <button type="submit" name="add">Add Product</button>
        <p class="note">Images are uploaded to the project's <code>/img/</code> folder so the admin and public pages show the same image.</p>
    </form>
</div>

</body>
</html>
