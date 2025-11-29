<?php
session_start();
require "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $query);

// If found
if (mysqli_num_rows($result) == 1) {
    
    $_SESSION['logged_in'] = true;
    $_SESSION['email'] = $email;

    header("Location: dashboard.php");
    exit;
}

// If not found
header("Location: ngo-login.php?error=1");
exit;
?>
