<?php
require "db.php";

// IMAGE UPLOAD
$imageName = time() . "-" . $_FILES["image"]["name"];
$targetPath = "uploads/" . $imageName;

if (!is_dir("uploads")) {
    mkdir("uploads");
}

move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath);

// FORM FIELDS
$location = $_POST['location'];
$condition = $_POST['dog_condition'];
$notes = $_POST['notes'];
$phone = $_POST['phone'];

$sql = "INSERT INTO rescue_reports (image, location, dog_condition, notes, phone)
        VALUES ('$imageName', '$location', '$dog_condition', '$notes', '$phone')";

if (mysqli_query($conn, $sql)) {
    echo "<h2>Report Submitted Successfully!</h2>";
    echo "<a href='report.php'>Submit Another</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
