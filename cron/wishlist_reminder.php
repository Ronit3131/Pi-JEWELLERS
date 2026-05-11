<?php
/* WISHLIST REMINDER CRON SCRIPT */
/* This script should be run daily to notify users about items in their wishlist for 30+ days */

// If running from browser, set a security key or check for admin session
// if (php_sapi_name() !== 'cli') { ... }

include(__DIR__ . "/../includes/db.php");
include(__DIR__ . "/../includes/mail_helper.php");

// Find wishlist items added more than 30 days ago where user hasn't been reminded recently
// (We might need a 'reminded' column in the wishlist table to avoid spamming)
// For now, we fetch all items > 30 days
$query = "
    SELECT w.*, u.email, u.FirstName, p.name AS product_name 
    FROM wishlist w
    JOIN users u ON w.user_id = u.id
    JOIN products p ON w.product_id = p.id
    WHERE w.added_on <= DATE_SUB(NOW(), INTERVAL 30 DAY)
";

$result = mysqli_query($conn, $query);

$sent_count = 0;
while($row = mysqli_fetch_assoc($result)) {
    $to = $row['email'];
    $name = $row['FirstName'];
    $p_name = $row['product_name'];
    
    $subject = "Don't forget your wishlist! - Pi Jewellers";
    $body = "
        <h2>Hello $name,</h2>
        <p>We noticed that you have <strong>$p_name</strong> in your wishlist for over a month now!</p>
        <p>It's still waiting for you. Why not treat yourself today?</p>
        <br>
        <p><a href='http://localhost/Pi%20Jewellers/wishlist.php' style='background:#9A0162; color:#fff; padding:10px 20px; text-decoration:none; border-radius:5px;'>View Wishlist</a></p>
        <br>
        <p>Best Regards,<br>Pi Jewellers Team</p>
    ";
    
    if(send_pi_mail($to, $subject, $body)) {
        $sent_count++;
        // Ideally, update a 'reminded_at' column here to avoid sending every day
    }
}

echo "Wishlist reminders sent: $sent_count\n";
?>
