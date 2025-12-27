<?php
// generate_admin_hash.php
// Run this once in the browser (or CLI) and then delete the file for security.

// CHANGE the password below if you want another password:
$password = 'Admin@12345';

$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Admin password hash generator</h2>";
echo "<p>Password: <strong>" . htmlspecialchars($password) . "</strong></p>";
echo "<p>Hash (copy this):</p>";
echo "<textarea rows='4' cols='80'>" . $hash . "</textarea>";
echo "<p><em>After copying the hash, delete this file from the server.</em></p>";
?>
