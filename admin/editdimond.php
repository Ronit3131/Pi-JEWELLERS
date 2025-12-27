<?php
session_start();
include(__DIR__ . "/../includes/db.php");

// admin only (kept your existing redirect filename)
if (!isset($_SESSION['admin_email'])) {
    header("Location: adminsingin.php");
    exit();
}

// Get product ID from GET
if (!isset($_GET['id'])) {
    header("Location: managedimond.php");
    exit();
}

$id = intval($_GET['id']);

// fetch product
$query = "SELECT * FROM products WHERE id=$id AND category='diamond'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Product not found.";
    exit();
}

$product = mysqli_fetch_assoc($result);

// allowed dropdown values
$cuts = ['Excellent','Very Good','Good','Fair','Poor'];
$colors = ['D','E','F','G','H','I','J','K+'];
$clarities = ['FL','IF','VVS1','VVS2','VS1','VS2','SI1','SI2','I1'];

$errors = [];

if (isset($_POST['update'])) {
    // sanitize and trim
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $carat = trim($_POST['carat'] ?? '');
    $price_per_ct = trim($_POST['price_per_ct'] ?? '');
    $cut = $_POST['cut'] ?? '';
    $color = $_POST['color'] ?? '';
    $clarity = $_POST['clarity'] ?? '';
    $dimensions = trim($_POST['dimensions'] ?? '');

    // validation
    if ($name === '') $errors[] = "Name is required.";
    if ($carat === '' || !is_numeric($carat) || floatval($carat) <= 0) $errors[] = "Valid carat value is required.";
    if ($price !== '' && (!is_numeric($price) || floatval($price) < 0)) $errors[] = "Enter a valid price or leave blank if using price per carat.";
    if ($price_per_ct !== '' && (!is_numeric($price_per_ct) || floatval($price_per_ct) < 0)) $errors[] = "Enter a valid price per carat or leave blank.";
    if (!in_array($cut, $cuts, true)) $errors[] = "Select a valid cut.";
    if (!in_array($color, $colors, true)) $errors[] = "Select a valid color.";
    if (!in_array($clarity, $clarities, true)) $errors[] = "Select a valid clarity.";

    // image handling
    $new_image_name = $product['image']; // default to existing
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $candidate_tmp = $_FILES['image']['tmp_name'];
        $candidate_name = basename($_FILES['image']['name']);

        // basic mime check
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $candidate_tmp);
        finfo_close($finfo);
        $allowed_types = ['image/jpeg','image/png','image/gif','image/webp'];
        if (!in_array($mime, $allowed_types, true)) {
            $errors[] = "Unsupported image type. Use JPG, PNG, GIF or WEBP.";
        } else {
            // move to canonical project /img/ folder
            $upload_dir = __DIR__ . "/../img/";
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $target = $upload_dir . $candidate_name;
            if (!move_uploaded_file($candidate_tmp, $target)) {
                $errors[] = "Failed to move uploaded image. Check folder permissions.";
            } else {
                $new_image_name = $candidate_name;
            }
        }
    }

    if (empty($errors)) {
        // normalize values
        $name_db = mysqli_real_escape_string($conn, $name);
        $price_db = ($price === '') ? 'NULL' : "'" . mysqli_real_escape_string($conn, number_format((float)$price, 2, '.', '')) . "'";
        $ppc_db = ($price_per_ct === '') ? 'NULL' : "'" . mysqli_real_escape_string($conn, number_format((float)$price_per_ct, 2, '.', '')) . "'";
        $carat_db = number_format((float)$carat, 3, '.', '');
        $cut_db = mysqli_real_escape_string($conn, $cut);
        $color_db = mysqli_real_escape_string($conn, $color);
        $clarity_db = mysqli_real_escape_string($conn, $clarity);
        $dimensions_db = mysqli_real_escape_string($conn, $dimensions);
        $image_db = mysqli_real_escape_string($conn, $new_image_name);

        // update query
        $sql = "
            UPDATE products SET
                name = '$name_db',
                price = $price_db,
                price_per_carat = $ppc_db,
                image = '$image_db',
                carat = $carat_db,
                cut = '$cut_db',
                color = '$color_db',
                clarity = '$clarity_db',
                dimensions = '$dimensions_db'
            WHERE id = $id AND category = 'diamond'
        ";

        if (!mysqli_query($conn, $sql)) {
            $errors[] = "Database error: " . mysqli_error($conn);
        } else {
            header("Location: managedimond.php");
            exit();
        }
    }
}

// helper to resolve admin image src for display (tries various locations)
function resolve_admin_image_src($imageName) {
    $imageName = basename($imageName);
    if (!$imageName) return '/img/placeholder.jpg';

    // 1) doc root /img/
    $docRootCandidate = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/img/' . $imageName;
    if (file_exists($docRootCandidate)) return '/img/' . rawurlencode($imageName);

    // 2) admin local img/
    $adminLocal = __DIR__ . '/img/' . $imageName;
    if (file_exists($adminLocal)) return 'img/' . rawurlencode($imageName);

    // 3) project ../img/
    $upOne = __DIR__ . '/../img/' . $imageName;
    if (file_exists($upOne)) return '../img/' . rawurlencode($imageName);

    // fallback
    return '/img/placeholder.jpg';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Diamond Product</title>
<style>
body { font-family: sans-serif; padding: 20px; background:#f7f7f7; }
.form { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); max-width: 520px; margin:auto; }
input[type=text], input[type=number], input[type=file], select { width:100%; padding:8px; margin:8px 0; border:1px solid #ddd; border-radius:4px; box-sizing:border-box; }
button[type=submit] { background:#9A0162; color:#fff; padding:10px 15px; border:none; border-radius:4px; cursor:pointer; width:100%; font-weight:600; }
button[type=submit]:hover { background:#7a014f; }
label { font-weight:600; display:block; margin-top:8px; }
.current-image img { margin-top:10px; border-radius:4px; border:1px solid #eee; }
.error { background:#fff6f6; color:#b00020; padding:8px; border-radius:4px; margin-bottom:10px; border:1px solid #f1c2c2; }
.note { font-size:0.9rem; color:#555; margin-top:6px; }
</style>
</head>
<body>

<h2 style="text-align:center; color:#9A0162;">Edit Diamond Product</h2>

<?php if (!empty($errors)): ?>
    <div class="error" style="max-width:520px;margin:10px auto;">
        <?php foreach ($errors as $e): ?>
            <div><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form class="form" method="POST" enctype="multipart/form-data" novalidate>
    <label for="name">Name</label>
    <input id="name" type="text" name="name" value="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>" required>

    <label for="carat">Carat (ct)</label>
    <input id="carat" type="number" name="carat" step="0.001" min="0.001" value="<?php echo number_format((float)$product['carat'], 3, '.', ''); ?>" required>

    <label for="price_per_ct">Price per ct (₹) — optional</label>
    <input id="price_per_ct" type="number" name="price_per_ct" step="0.01" value="<?php echo htmlspecialchars($product['price_per_carat'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

    <label for="price">Price (₹) — optional (final price)</label>
    <input id="price" type="number" name="price" step="0.01" value="<?php echo htmlspecialchars($product['price'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

    <label for="cut">Cut</label>
    <select id="cut" name="cut" required>
        <?php foreach ($cuts as $c): $sel = ((string)($product['cut'] ?? '') === (string)$c) ? 'selected' : ''; ?>
            <option value="<?php echo $c; ?>" <?php echo $sel; ?>><?php echo $c; ?></option>
        <?php endforeach; ?>
    </select>

    <label for="color">Color</label>
    <select id="color" name="color" required>
        <?php foreach ($colors as $c): $sel = ((string)($product['color'] ?? '') === (string)$c) ? 'selected' : ''; ?>
            <option value="<?php echo $c; ?>" <?php echo $sel; ?>><?php echo $c; ?></option>
        <?php endforeach; ?>
    </select>

    <label for="clarity">Clarity</label>
    <select id="clarity" name="clarity" required>
        <?php foreach ($clarities as $c): $sel = ((string)($product['clarity'] ?? '') === (string)$c) ? 'selected' : ''; ?>
            <option value="<?php echo $c; ?>" <?php echo $sel; ?>><?php echo $c; ?></option>
        <?php endforeach; ?>
    </select>

    <label for="dimensions">Dimensions (mm) — optional</label>
    <input id="dimensions" type="text" name="dimensions" placeholder="e.g. 6.40 x 6.40 x 3.95" value="<?php echo htmlspecialchars($product['dimensions'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

    <label for="image">Image (leave empty to keep current)</label>
    <input id="image" type="file" name="image" accept="image/*">
    <div class="current-image" style="max-width:520px;">
        <span class="note">Current Image:</span><br>
        <img src="<?php echo resolve_admin_image_src($product['image'] ?? ''); ?>" width="140" alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <button type="submit" name="update">Update Product</button>
</form>

</body>
</html>
