<?php
session_start();
require "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

// Query database 
$sql = "SELECT * FROM volunteers WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $_SESSION['volunteer_logged_in'] = true;
    $_SESSION['volunteer_email'] = $email;
    header("Location: volunteer-dashboard.php");
    exit;
}

$_SESSION['login_error'] = "Invalid email or password!";
header("Location: volunteer-login.php");
exit;
?>
