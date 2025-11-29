<?php
session_start();
require "db.php";

if (!isset($_SESSION['volunteer_logged_in'])) {
    header("Location: volunteer-login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM rescue_reports ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Volunteer Dashboard</title>

<style>
body{ margin:0; background:#f0f7ff; font-family:'Segoe UI'; }
header{
    padding:15px 40px; background:#0057b7; color:white;
    display:flex; justify-content:space-between; align-items:center;
}
header a{ color:white; text-decoration:none; }
.container{ padding:30px; }
.card{
    display:flex; background:white; padding:20px;
    margin-bottom:20px; border-radius:12px;
    box-shadow:0 4px 12px #0003;
}
.card img{ width:150px; height:120px; object-fit:cover; border-radius:10px; margin-right:20px; }
button{
    padding:10px 18px; background:#0057b7;
    border:none; color:white; border-radius:8px; margin-right:10px;
}
</style>

</head>
<body>

<header>
    <h2>🐾 Volunteer Dashboard</h2>
    <a href="logout.php">Logout</a>
</header>

<div class="container">
    <h2>New Rescue Reports</h2>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
        <img src="uploads/<?= $row['image'] ?>">
        <div>
            <h3><?= $row["dog_condition"] ?> - <?= $row["location"] ?></h3>
            <p><b>Phone:</b> <?= $row["phone"] ?></p>
            <p><b>Reported:</b> <?= $row["created_at"] ?></p>
            <p><b>state:</b> <?= $row["notes"] ?></p>

            <!-- Simple JS functions called here -->
            <button onclick="acceptReport(<?= $row['id'] ?>)">Accept</button>
            <button onclick="ignoreReport(<?= $row['id'] ?>)" style="background:#999;">Ignore</button>
        </div>
    </div>
    <?php } ?>

</div>

<!-- SIMPLE JAVASCRIPT ADDED HERE -->
<script>
    function acceptReport(id) {
        alert("You accepted report ID: " + id);
    }

    function ignoreReport(id) {
        alert("You ignored report ID: " + id);
    }
</script>

</body>
</html>
