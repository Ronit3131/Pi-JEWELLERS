<?php
// ----------------------------
// Database Configuration
// ----------------------------
$host = "localhost";       // Usually localhost
$dbname = "pijewellers";   // Your database name
$username = "root";        // Your MySQL username
$password = "";            // Your MySQL password

// ----------------------------
// Create Connection
// ----------------------------
$conn = new mysqli($host, $username, $password, $dbname);

// ----------------------------
// Check Connection
// ----------------------------
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Optional: set charset to handle UTF-8
$conn->set_charset("utf8");

?>
