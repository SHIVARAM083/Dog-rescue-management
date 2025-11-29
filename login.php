<?php
session_start();

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NGO Login</title>

<style>
body{ background:#eaf4ff; font-family:'Segoe UI'; margin:0; }
header{
    padding:15px 40px; background:#0066cc; color:white;
    display:flex; justify-content:space-between; align-items:center;
}
header a{ color:white; text-decoration:none; }

.card{
    max-width:420px; margin:70px auto; background:white;
    padding:30px; border-radius:12px; box-shadow:0 6px 15px #0004;
}
input{ width:100%; padding:13px; margin:15px 0; border-radius:8px; border:1px solid #ccc; }
button{
    width:100%; padding:14px; background:#0066cc;
    color:white; border:none; border-radius:8px; cursor:pointer;
}
.error { color: red; text-align:center; }
</style>

</head>
<body>

<header>
    <h2>🐾 NGO Admin Login</h2>
    <a href="index.html">Home</a>
</header>

<div class="card">
    <h2>NGO Login</h2>

    <?php if(isset($_GET['error'])) { ?>
        <p class="error">Invalid email or password!</p>
    <?php } ?>

    <!-- FIXED: sends to login processor -->
    <form action="ngo-login-process.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Login</button>
    </form>
</div>

</body>
</html>
