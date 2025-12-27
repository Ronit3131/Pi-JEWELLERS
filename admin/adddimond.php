<?php
session_start();
include(__DIR__ . "/../includes/db.php");

// Restrict access to admin only
if (!isset($_SESSION['admin_email'])) {
    // Change this to your actual admin signin filename if different
    header("Location: adminsignin.php");
    exit();
}

$errors = [];

// allowed values
$cuts = ['Excellent','Very Good','Good','Fair','Poor'];
$colors = ['D','E','F','G','H','I','J','K+'];
$clarities = ['FL','IF','VVS1','VVS2','VS1','VS2','SI1','SI2','I1'];

if (isset($_POST['add'])) {
    // sanitize inputs
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $carat = trim($_POST['carat'] ?? '');
    $price_per_ct = trim($_POST['price_per_ct'] ?? '');
    $cut = $_POST['cut'] ?? '';
    $color = $_POST['color'] ?? '';
    $clarity = $_POST['clarity'] ?? '';
    $dimensions = trim($_POST['dimensions'] ?? '');

    // validate
    if ($name === '') $errors[] = "Name is required.";
    if ($carat === '' || !is_numeric($carat) || floatval($carat) <= 0) $errors[] = "Valid carat value is required (greater than 0).";
    if ($price !== '' && (!is_numeric($price) || floatval($price) < 0)) $errors[] = "Enter a valid price or leave empty if using price per carat.";
    if ($price_per_ct !== '' && (!is_numeric($price_per_ct) || floatval($price_per_ct) < 0)) $errors[] = "Enter a valid price per carat or leave empty.";
    if (!in_array($cut, $cuts, true)) $errors[] = "Select a valid cut.";
    if (!in_array($color, $colors, true)) $errors[] = "Select a valid color.";
    if (!in_array($clarity, $clarities, true)) $errors[] = "Select a valid clarity.";

    // image validation
    if (!isset($_FILES['image']) || $_FILES['image']['name'] === '') {
        $errors[] = "Please upload an image.";
    } else {
        $tmp_name = $_FILES['image']['tmp_name'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $tmp_name);
        finfo_close($finfo);
        $allowed_types = ['image/jpeg','image/png','image/gif','image/webp'];
        if (!in_array($mime, $allowed_types, true)) {
            $errors[] = "Unsupported image type. Use JPG, PNG, GIF or WEBP.";
        }
    }

    if (empty($errors)) {
        // prepare values
        $name_db = mysqli_real_escape_string($conn, $name);
        $carat_db = number_format((float)$carat, 3, '.', '');
        // price_per_carat SQL expression (NULL or quoted)
        $ppc_db = ($price_per_ct === '') ? 'NULL' : "'" . mysqli_real_escape_string($conn, number_format((float)$price_per_ct, 2, '.', '')) . "'";
        $cut_db = mysqli_real_escape_string($conn, $cut);
        $color_db = mysqli_real_escape_string($conn, $color);
        $clarity_db = mysqli_real_escape_string($conn, $clarity);
        $dimensions_db = mysqli_real_escape_string($conn, $dimensions);

        // compute final price_value (string) — never NULL
        if ($price !== '' && is_numeric($price)) {
            $price_value = number_format((float)$price, 2, '.', '');
        } elseif ($price_per_ct !== '' && is_numeric($price_per_ct)) {
            // compute from carat and price per ct
            $price_value = number_format((float)$carat * (float)$price_per_ct, 2, '.', '');
        } else {
            // fallback default (change this if you prefer another default)
            $price_value = '0.00';
        }

        // handle image upload to canonical project /img/ folder
        $image_name = basename($_FILES['image']['name']);
        $tmp_name = $_FILES['image']['tmp_name'];
        $upload_dir = __DIR__ . "/../img/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $target_path = $upload_dir . $image_name;

        if (!move_uploaded_file($tmp_name, $target_path)) {
            $errors[] = "Failed to move uploaded image. Check folder permissions.";
        } else {
            $image_db = mysqli_real_escape_string($conn, $image_name);

            // insert into DB — price is always a quoted value (not NULL)
            $price_sql = "'" . mysqli_real_escape_string($conn, $price_value) . "'";

            $sql = "INSERT INTO products (name, price, price_per_carat, image, category, carat, cut, color, clarity, dimensions)
                    VALUES ('$name_db', $price_sql, $ppc_db, '$image_db', 'diamond', $carat_db, '$cut_db', '$color_db', '$clarity_db', '$dimensions_db')";

            if (!mysqli_query($conn, $sql)) {
                $errors[] = "Database error: " . mysqli_error($conn);
            } else {
                // IMPORTANT: redirect to the correct admin manage page (fix filename here)
                header("Location: managedimond.php");
                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Add Diamond Product</title>
<style>
/* same styling as before */
body { font-family:sans-serif; padding:20px; background:#f7f7f7; }
.form-wrap { background:#fff; padding:20px; max-width:560px; margin:30px auto; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.08); }
label { display:block; margin:8px 0 4px; font-weight:600; }
input[type=text], input[type=number], input[type=file], select { width:100%; padding:8px; border:1px solid #ddd; border-radius:4px; box-sizing:border-box; margin-bottom:10px; }
button { background:#9A0162; color:#fff; padding:10px 14px; border:none; border-radius:6px; cursor:pointer; font-weight:600; width:100%; }
button:hover { background:#7a014f; }
.error { background:#fff6f6; color:#b00020; padding:8px; border-radius:4px; border:1px solid #f1c2c2; margin-bottom:12px; }
.note { font-size:0.9rem; color:#555; margin-top:6px; }
</style>
</head>
<body>

<div class="form-wrap">
    <h2 style="text-align:center; color:#9A0162;">Add Diamond Product</h2>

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

        <label for="carat">Carat (ct)</label>
        <input id="carat" name="carat" type="number" step="0.001" min="0.001" required value="<?php echo isset($carat) ? htmlspecialchars($carat, ENT_QUOTES, 'UTF-8') : ''; ?>">

        <label for="price_per_ct">Price per ct (₹) — optional</label>
        <input id="price_per_ct" name="price_per_ct" type="number" step="0.01" value="<?php echo isset($price_per_ct) ? htmlspecialchars($price_per_ct, ENT_QUOTES, 'UTF-8') : ''; ?>">

        <label for="price">Price (₹) — optional (final price)</label>
        <input id="price" name="price" type="number" step="0.01" value="<?php echo isset($price) ? htmlspecialchars($price, ENT_QUOTES, 'UTF-8') : ''; ?>">

        <label for="cut">Cut</label>
        <select id="cut" name="cut" required>
            <?php foreach ($cuts as $c): $sel = (isset($cut) && $cut === $c) ? 'selected' : ''; ?>
                <option value="<?php echo $c; ?>" <?php echo $sel; ?>><?php echo $c; ?></option>
            <?php endforeach; ?>
        </select>

        <label for="color">Color</label>
        <select id="color" name="color" required>
            <?php foreach ($colors as $c): $sel = (isset($color) && $color === $c) ? 'selected' : ''; ?>
                <option value="<?php echo $c; ?>" <?php echo $sel; ?>><?php echo $c; ?></option>
            <?php endforeach; ?>
        </select>

        <label for="clarity">Clarity</label>
        <select id="clarity" name="clarity" required>
            <?php foreach ($clarities as $c): $sel = (isset($clarity) && $clarity === $c) ? 'selected' : ''; ?>
                <option value="<?php echo $c; ?>" <?php echo $sel; ?>><?php echo $c; ?></option>
            <?php endforeach; ?>
        </select>

        <label for="dimensions">Dimensions (mm) — optional</label>
        <input id="dimensions" name="dimensions" type="text" placeholder="e.g. 6.40 x 6.40 x 3.95" value="<?php echo isset($dimensions) ? htmlspecialchars($dimensions, ENT_QUOTES, 'UTF-8') : ''; ?>">

        <label for="image">Image</label>
        <input id="image" name="image" type="file" accept="image/*" required>

        <button type="submit" name="add">Add Diamond</button>
        <p class="note">Images are uploaded to the project's <code>/img/</code> folder so admin and public pages use the same images.</p>
    </form>
</div>

</body>
</html>
