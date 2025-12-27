<?php
session_start();
include("includes/db.php");

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstName = mysqli_real_escape_string($conn, $_POST['FirstName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['LastName']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['PhoneNumber']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmpassword'];

    if ($password !== $confirmPassword) {
        $error = "Passwords do not match!";
    } else {
        // Check if email already exists (case-insensitive)
        $checkQuery = "SELECT * FROM users WHERE LOWER(email)=LOWER('$email')";
        $checkResult = mysqli_query($conn, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            $error = "Email already registered!";
        } else {
            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user into database
            $insertQuery = "INSERT INTO users (FirstName, LastName, email, PhoneNumber, country, state, password) 
                            VALUES ('$firstName', '$lastName', '$email', '$phone', '$country', '$state', '$hashedPassword')";
            if (mysqli_query($conn, $insertQuery)) {
                $success = "Registration successful! You can now <a href='signin1.php'>Log In</a>.";
            } else {
                $error = "Database error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up - Pi Jewellers</title>
<link rel="stylesheet" href="css/singup.css">
</head>
<body>

<div class="form-wrapper">
    <?php if($error != ""): ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if($success != ""): ?>
        <div class="success-msg"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="form">
        <div class="registration">
            <h2>Register Your Account</h2>
        </div>

        <form id="signupForm" method="POST" action="">
            <div class="formcon">
                <div class="name">
                    <input type="text" name="FirstName" placeholder="First Name" required>
                    <input type="text" name="LastName" placeholder="Last Name" required>
                </div>

                <div class="contact">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="text" name="PhoneNumber" placeholder="Phone Number" required>
                </div>

                <div class="Country">
                    <select id="country" name="country" onchange="updateStates()" required>
                        <option value="">--Select Country--</option>
                        <option value="Sri Lanka">Sri Lanka</option>
                        <option value="India">India</option>
                        <option value="United Kingdom">United Kingdom</option>
                        <option value="United States">United States</option>
                        <option value="Australia">Australia</option>
                        <option value="Canada">Canada</option>
                        <option value="Indonesia">Indonesia</option>
                    </select>
                    <select id="state" name="state" required>
                        <option value="">-- Select State --</option>
                    </select>
                </div>

                <div class="password">
                    <input type="password" name="password" placeholder="Create Password" required>
                    <input type="password" name="confirmpassword" placeholder="Confirm Password" required>
                </div>
            </div>

            <input type="submit" value="Sign Up" class="singup">
        </form>

        <div class="nxtlog">
            Already have an account? <a href="signin1.php">Log In</a>
        </div>
    </div>
</div>

<!-- JQuery -->
<script src="js/jquery.min.js"></script>
<script src="js/jquery.validate.min.js"></script>
<script src="js/signup.js"></script>

<script>
if (typeof jQuery === 'undefined') {
    alert("❌ jQuery failed to load. Check js/jquery.min.js exists.");
    document.getElementById('signupForm').addEventListener('submit', function(e) {
        e.preventDefault();
        alert("Form blocked — jQuery not loaded.");
    });
}
</script>

</body>
</html>
