<?php
require(__DIR__ . "/includes/user_auth.php");

include("includes/db.php");

// Handle form submission
$success = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert message into contact_messages table with current timestamp
    $query = "INSERT INTO contact_messages (name, email, message, sent_on) VALUES ('$name', '$email', '$message', NOW())";
    if(mysqli_query($conn, $query)){
        $success = "Thank you! Your message has been sent.";
        
        // Send Acknowledgement Email
        include_once("includes/mail_helper.php");
        $subject = "We received your message - Pi Jewellers";
        $body = "
            <h2>Hello $name,</h2>
            <p>Thank you for reaching out to Pi Jewellers. We have received your message and will get back to you shortly.</p>
            <p><strong>Your Message:</strong><br><em>$message</em></p>
            <br>
            <p>Best Regards,<br>Pi Jewellers Team</p>
        ";
        send_pi_mail($email, $subject, $body);
    } else {
        $success = "Sorry! Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - Pi Jewellers</title>
<link rel="stylesheet" href="css/contactus.css">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>


<?php include("includes/navbar.php"); ?>

<main>
    <div class="allcontact">
        <div class="context">
            <h2>Contact Us</h2>
            <p>We’d love to hear from you! Whether you’re looking for timeless jewellery, need assistance with your order, or simply want to know more about Pi Jewellers — we’re here to help.</p>

            <div class="coninfo">
                <p><strong>📍 Address:</strong> Pi Jewellers, Valsad, Gujarat, India</p>
                <p>📞 Phone: +91 9924579309</p>
                <p>✉️ Email: <a class="coneml" href="mailto:pijewellers@gmail.com">pijewellers@gmail.com</a></p>
            </div>

            <!-- ✅ Success message -->
            <?php if($success) echo "<p style='color:green;'>$success</p>"; ?>

            <form class="conform" method="POST">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="message" placeholder="Your Message" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </div>
</main>

<!-- Footer -->
<?php include("includes/footer.html"); ?>
<script src="js/include.js"></script>

</body>
</html>
