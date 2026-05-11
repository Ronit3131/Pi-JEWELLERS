<?php
session_start();

/* PREVENT CACHING OF LOGIN PAGE */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['user_id'])) {
    header("Location: index1.php");
    exit();
}
include("includes/db.php");

$error = "";


// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);

    // Fetch user
    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true); // secure session id
            $_SESSION['user_email'] = $user['email']; // keeping for backward compatibility if any
            $_SESSION['email'] = $user['email'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = trim($user['FirstName'] . ' ' . $user['LastName']);
            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
            header("Location: index1.php");
            exit();
        } else {
            $error = "Invalid password.";
        }

    } else {
        $error = "Email not registered.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In - Pi Jewellers</title>
<link rel="stylesheet" href="css/singin.css">
</head>
<body>

<div class="formcon">
    <?php if ($error != ""): ?>
        <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="heading">
        <h2>Sign In</h2>
    </div>

    <div class="form">
        <form method="POST" action="">
            <div class="input">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="submit-btn">Sign In</button>
        </form>

        <div class="singup">
            Don’t have an account? <a href="signup1.php">Sign Up</a>
        </div>
    </div>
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
