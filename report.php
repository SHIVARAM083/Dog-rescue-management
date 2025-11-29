<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Report Rescue</title>

<style>
body{ margin:0; font-family:'Segoe UI'; background:#f2f2f2; }
header{
    padding:15px 40px; background:#ff6b35; color:white;
    display:flex; justify-content:space-between; align-items:center;
}
header a{ color:white; text-decoration:none; font-weight:600; }
.container{
    width:90%; max-width:600px; margin:40px auto;
    background:white; padding:30px; border-radius:12px;
    box-shadow:0 6px 15px #0002;
}
.container h2{ text-align:center; margin-bottom:20px; }
input,select,textarea{
    width:100%; padding:12px; border:1px solid #ddd;
    border-radius:8px; margin:10px 0; font-size:15px;
}
button{
    width:100%; padding:14px; background:#ff6b35;
    border:none; color:white; border-radius:8px;
    font-size:18px; cursor:pointer; transition:.3s;
}
button:hover{ background:#ff4c00; }
</style>
</head>

<body>

<header>
    <h2>🐾 Report Rescue</h2>
    <a href="index.html">Home</a>
</header>

<div class="container">
    <h2>Report an Injured Dog</h2>

    <form action="submit-report.php" method="POST" enctype="multipart/form-data">

        <label>Upload Image</label>
        <input type="file" name="image" accept="image/*" required>

        <label>Location</label>
        <input type="text" name="location" placeholder="Enter location" required>

        <label>Condition</label>
        <select name="condition">
            <option>Injured</option>
            <option>Puppy</option>
            <option>Sick</option>
            <option>Accident</option>
        </select>

        <label>Notes</label>
        <textarea name="notes" rows="4" placeholder="Describe the situation..." required></textarea>

        <label>Your Phone Number</label>
        <input type="text" name="phone" placeholder="Mobile Number" required>

        <button type="submit">Submit Report</button>
    </form>
</div>

</body>
</html>
