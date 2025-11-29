<?php
session_start();

// Prevent access without login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ngo-login.php");
    exit;
}

require "db.php";

// Fetch all reports
$sql = "SELECT * FROM rescue_reports ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NGO Dashboard</title>

<style>
body{ margin:0; background:#fff1f1; font-family:'Segoe UI'; }
header{
    padding:15px 40px; background:#cc0000; color:white;
    display:flex; justify-content:space-between; align-items:center;
}
header a{ color:white; text-decoration:none; }

.container{ padding:30px; }
.card{
    display:flex; padding:20px; background:white;
    margin-bottom:20px; border-radius:12px;
    box-shadow:0 6px 15px #0003;
}
.card img{ width:150px; border-radius:10px; margin-right:20px; }
button{
    padding:10px 18px; border:none; background:#cc0000;
    color:white; border-radius:6px; cursor:pointer;
}
</style>
</head>

<body>

<header>
    <h2>🐾 NGO Dashboard</h2>
    <a href="logout.php">Logout</a>
</header>

<div class="container">
    <h2>All Rescue Reports</h2>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <div class="card">
            <img src="uploads/<?= $row['image'] ?>">
            <div>
                <h3><?php echo $row['dog_condition']; ?>
                <?php echo $row['location']; ?></h3>
                <p>Status: <?php echo $row['status']; ?></p>

                <form action="assign-volunteer.php" method="POST">
                    <input type="hidden" name="report_id" value="<?php echo $row['id']; ?>">
                    <button type="submit">Assign Volunteer</button>
                </form>
            </div>
        </div>
    <?php
        }
    } else {
        echo "<p>No reports found.</p>";
    }
    ?>
</div>

</body>
</html>
