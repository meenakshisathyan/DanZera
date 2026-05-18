<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recorded Classes</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f0f2f5;
    ;
}
h1 {
    text-align: center;
    color: #333;
    margin-bottom: 30px;
}
.container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}
.card {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    padding: 20px;
    width: 300px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
}
.card h3 {
    margin-top: 0;
    color: #007bff;
    font-size: 20px;
    margin-bottom: 10px;
}
.card p {
    font-size: 14px;
    color: #555;
    margin-bottom: 15px;
}
.card video {
    width: 100%;
    height: 180px;
    border-radius: 8px;
    object-fit: cover;
}
</style>
</head>
<body>

<h1>Recorded Classes</h1>
<div class="container">
<?php
$sel = "SELECT * FROM tbl_recordedclass";
$result = $Con->query($sel);

if ($result && $result->num_rows > 0) {
    while ($data = $result->fetch_assoc()) {
?>
    <div class="card">
        <h3><?php echo htmlspecialchars($data['recordedclass_title']); ?></h3>
        <p><?php echo htmlspecialchars($data['recordedclass_description']); ?></p>
        <video controls>
            <source src="../Assets/RecordedClass/<?php echo htmlspecialchars($data['recordedclass_file']); ?>" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
<?php
    }
} else {
    echo "<p style='text-align:center; color:#666;'>No recorded classes available.</p>";
}
?>
</div>

</body>
</html>
<?php
include('Footer.php');
?>
