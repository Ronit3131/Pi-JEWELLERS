<?php
session_start();

/* PREVENT CACHING OF LOGIN PAGE */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['admin_id'])) {
    header("Location: admindashboard.php");
    exit();
}
include("../includes/db.php"); 

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Please enter email and password.";
    } else {
        
        $stmt = $conn->prepare("SELECT id, email, password FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        if (!$stmt->execute()) {
            $error = "Database error. Try again.";
        } else {
            $res = $stmt->get_result();
            if ($res && $res->num_rows === 1) {
                $admin = $res->fetch_assoc();

                if (password_verify($password, $admin['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_email'] = $admin['email'];
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_user_agent'] = $_SERVER['HTTP_USER_AGENT'];

                    header("Location: admindashboard.php");
                    exit();
                } else {
                    $error = "Invalid password.";
                }
            } else {
                $error = "Admin not found.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Admin Sign In</title>
<style>
    
body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:40px; }
.container { max-width:420px; margin:0 auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#9A0162; }
label { display:block; margin-top:10px; font-weight:600; }
input[type="email"], input[type="password"] { width:100%; padding:10px; margin-top:6px; border:1px solid #ddd; border-radius:4px; }
input[type="submit"] { margin-top:15px; width:100%; background:#9A0162; color:#fff; padding:10px; border:none; border-radius:4px; cursor:pointer; font-weight:600; }
.error { color:#b00020; text-align:center; margin-bottom:10px; }
</style>
</head>
<body>
<div class="container">
    <h2>Admin Sign In</h2>
    <?php if($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" required placeholder="Enter email">

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required placeholder="Enter password">

        <input type="submit" value="Sign In">
    </form>
</div>
<script>
    // Force reload on back button to avoid cached login page when already logged in
    window.addEventListener("pageshow", function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>
</body>
</html>
