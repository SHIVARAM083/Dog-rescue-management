<?php
session_start();
require "db.php";

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM rescue_reports ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>All Rescue Reports</title>

<!-- Bootstrap CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css"/>

<style>
body {
    background: #f4f7fb;
    font-family: "Segoe UI", sans-serif;
}

.header {
    background: #0d6efd;
    padding: 20px;
    color: white;
    text-align: center;
    margin-bottom: 30px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.table-container {
    width: 95%;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

table img {
    width: 120px;
    height: 90px;
    object-fit: cover;
    border-radius: 8px;
}

table tbody tr:hover {
    background: #f1f7ff;
    transition: 0.3s;
}
</style>

</head>

<body>

<div class="header">
    <h2>🐶 All Dog Rescue Reports</h2>
</div>

<div class="table-container">

<table class="table table-striped table-hover align-middle">
    <thead class="table-primary">
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Location</th>
            <th>Condition</th>
            <th>Notes</th>
            <th>Phone</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><strong><?= $row["id"] ?></strong></td>
            <td><img src="uploads/<?= $row["image"] ?>" alt="Dog"></td>
            <td><?= $row["location"] ?></td>
            <td><span class="badge bg-danger"><?= $row["condition"] ?></span></td>
            <td><?= $row["notes"] ?></td>
            <td><a href="tel:<?= $row["phone"] ?>" class="btn btn-sm btn-success">📞 Call</a></td>
            <td><?= $row["created_at"] ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>

</div>

</body>
</html>
