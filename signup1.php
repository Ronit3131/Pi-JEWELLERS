<?php
session_start();

/* PREVENT CACHING OF SIGNUP PAGE */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['user_email'])) {
    header("Location: index1.php");
    exit();
}
include("includes/db.php");

$error = "";
$success = "";

$formFirstName = "";
$formLastName = "";
$formEmail = "";
$formPhone = "";
$formCountry = "";
$formState = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstName = mysqli_real_escape_string($conn, $_POST['FirstName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['LastName']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['PhoneNumber']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmpassword'];

    $formFirstName = htmlspecialchars($_POST['FirstName']);
    $formLastName = htmlspecialchars($_POST['LastName']);
    $formPhone = htmlspecialchars($_POST['PhoneNumber']);
    $formCountry = htmlspecialchars($_POST['country']);
    $formState = htmlspecialchars($_POST['state']);

    if ($password !== $confirmPassword) {
        $error = "Passwords do not match!";
        $formEmail = htmlspecialchars($_POST['email']);
    }
    else {
        // Check if email already exists (case-insensitive)
        $checkQuery = "SELECT * FROM users WHERE LOWER(email)=LOWER('$email')";
        $checkResult = mysqli_query($conn, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            $error = "Email already registered!";
            // Make email empty specifically so user can re-type it
            $formEmail = ""; 
        }
        else {
            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user into database
            $insertQuery = "INSERT INTO users (FirstName, LastName, email, PhoneNumber, country, state, password) 
                            VALUES ('$firstName', '$lastName', '$email', '$phone', '$country', '$state', '$hashedPassword')";
            if (mysqli_query($conn, $insertQuery)) {
                $success = "Registration successful! You can now <a href='signin1.php'>Log In</a>.";
                
                // Send Welcome Email
                include_once("includes/mail_helper.php");
                $subject = "Welcome to Pi Jewellers!";
                $message = "
                    <h1>Welcome, $firstName!</h1>
                    <p>Thank you for registering at Pi Jewellers. We are excited to have you with us.</p>
                    <p>You can now explore our exclusive collection of Gold, Platinum, and Diamond jewellery.</p>
                    <br>
                    <p>Best Regards,<br>Pi Jewellers Team</p>
                ";
                send_pi_mail($email, $subject, $message);
            }
            else {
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
    <div id="globalFormErrors" class="error-container" <?php if ($error != "") echo 'style="display: block;"'; ?>>
        <?php if ($error != ""): ?>
            <div class="error-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#d32f2f" viewBox="0 0 16 16">
                    <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.122 1.754.98 1.754h13.713c.858 0 1.437-.976.98-1.754L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                </svg>
                <strong>Registration Error:</strong>
            </div>
            <ul class="error-list">
                <li><?php echo $error; ?></li>
            </ul>
        <?php endif; ?>
    </div>

    <div class="form">
        <?php if ($success != ""): ?>
            <div class="success-msg" style="text-align:center; padding:10px; background-color:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:8px; margin-bottom:15px; font-weight:600;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <div class="registration">
            <h2>Register Your Account</h2>
        </div>

        <form id="signupForm" method="POST" action="">
            <div class="formcon">
                <div class="name">
                    <input type="text" name="FirstName" placeholder="First Name" value="<?php echo $formFirstName; ?>" required>
                    <input type="text" name="LastName" placeholder="Last Name" value="<?php echo $formLastName; ?>" required>
                </div>

                <div class="contact">
                    <input type="email" name="email" placeholder="Email" value="<?php echo $formEmail; ?>" required>
                    <input type="text" name="PhoneNumber" placeholder="Phone Number" value="<?php echo $formPhone; ?>" required>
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
                    <div class="pass-wrapper">
                        <input type="password" id="password" name="password" placeholder="Create Password" required>
                        <span class="toggle-password" onclick="togglePassword('password', this)">👁️</span>
                    </div>
                    <div class="pass-wrapper">
                        <input type="password" id="confirmpassword" name="confirmpassword" placeholder="Confirm Password" required>
                        <span class="toggle-password" onclick="togglePassword('confirmpassword', this)">👁️</span>
                    </div>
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

function togglePassword(inputId, icon) {
    var input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = '🙈';
        icon.title = 'Hide password';
    } else {
        input.type = 'password';
        icon.innerHTML = '👁️';
        icon.title = 'Show password';
    }
}
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var preCountry = "<?php echo addslashes($formCountry); ?>";
        var preState = "<?php echo addslashes($formState); ?>";
        if (preCountry) {
            var countrySelect = document.getElementById("country");
            if (countrySelect) {
                countrySelect.value = preCountry;
                if (typeof updateStates === 'function') {
                    updateStates();
                }
                if (preState) {
                    var stateSelect = document.getElementById("state");
                    if (stateSelect) {
                        stateSelect.value = preState;
                    }
                }
            }
        }
    });
</script>

</body>
</html>
