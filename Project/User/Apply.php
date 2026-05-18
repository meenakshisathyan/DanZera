<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Header.php");

if(isset($_POST['btn_submit'])){
    $title = $_POST['application_title'];
    $content = $_POST['application_content'];
    $student_id = $_SESSION['uid']; // assuming logged-in student
    $file = $_FILES['application_file']['name'];
    $temp = $_FILES['application_file']['tmp_name'];

    // Move uploaded file
    move_uploaded_file($temp, "../Assets/Files/Application/" . $file);

    // Insert into database
    $insertQry = "INSERT INTO tbl_application(application_title, application_content, application_file, student_id) 
                  VALUES ('$title', '$content', '$file', '$student_id')";

    if($Con->query($insertQry)){
        echo "<script>alert('Application submitted successfully');</script>";
        echo "<script>window.location='HomePage.php';</script>";
    } else {
        echo "<script>alert('Error submitting application');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Submit Application</title>
<style>
/* body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #ffffff;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: 100vh;
} */

.form-card {
    background-color: #f8f9fa;
    padding: 30px 40px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    width: 400px;
    max-width: 95%;
}

.form-card h2 {
    text-align: center;
    color: #343a40;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    color: #343a40;
    font-weight: 600;
}

.form-group input[type="text"],
.form-group textarea,
.form-group input[type="file"] {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ced4da;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: all 0.3s;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #343a40;
    box-shadow: 0 0 6px rgba(52,58,64,0.3);
}

textarea {
    resize: vertical;
    min-height: 100px;
}

.submit-btn {
    width: 100%;
    padding: 12px;
    background-color: #343a40;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 10px;
    transition: all 0.3s;
}

.submit-btn:hover {
    background-color: #495057;
}
</style>
</head>
<body>

<div class="form-card">
    <h2>Apply for Fee Waiver</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="application_title">Application Title</label>
            <input type="text" name="application_title" id="application_title" required>
        </div>
        <div class="form-group">
            <label for="application_content">Application Content</label>
            <textarea name="application_content" id="application_content" required></textarea>
        </div>
        <div class="form-group">
            <label for="application_file">Upload File</label>
            <input type="file" name="application_file" id="application_file" required>
        </div>
        <button type="submit" name="btn_submit" class="submit-btn">Submit</button>
    </form>
</div>

</body>
</html>
<?php
include('Footer.php');
?>
