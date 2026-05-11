<?php


$password = "Ronit123"; // The password you want
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
echo $hashedPassword;
?>
