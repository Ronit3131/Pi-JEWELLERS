<?php
session_start();

// Clear all session data
session_unset();
session_destroy();

// Redirect to admin sign-in page
header("Location: adminsingin.php");
exit();
?>
