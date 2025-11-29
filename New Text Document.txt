<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Volunteer Login</title>

<style>
body{ margin:0; font-family:'Segoe UI'; background:#fff3e6; }
header{
    padding:15px 40px; background:#ff6b35; color:white;
    display:flex; justify-content:space-between; align-items:center;
}
header a{ color:white; text-decoration:none; }
.card{
    width:90%; max-width:420px; margin:60px auto;
    background:white; padding:30px; border-radius:12px;
    box-shadow:0 6px 15px #0003; text-align:center;
}
input{
    width:100%; padding:12px; margin:12px 0;
    border:1px solid #ddd; border-radius:8px;
}
button{
    width:100%; padding:14px; border:none; background:#ff6b35;
    color:white; font-size:18px; border-radius:8px; cursor:pointer;
}
.error { color: red; margin: 10px 0; }
</style>

</head>

<body>

<header>
    <h2>🐾 Volunteer Login</h2>
    <a href="index.html">Home</a>
</header>

<div class="card">
    <h2>Welcome Volunteer</h2>

    <?php if(isset($_SESSION["login_error"])): ?>
        <div class="error"><?= $_SESSION["login_error"]; unset($_SESSION["login_error"]); ?></div>
    <?php endif ?>

    <form action="volunteer-login-check.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Login</button>
    </form>
</div>

</body>
</html>
