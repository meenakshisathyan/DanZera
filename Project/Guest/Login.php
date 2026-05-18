<?php
include("../Assets/Connection/Connection.php");
session_start();

if(isset($_POST['btn_submit']))
{
    $email=$_POST['txt_email'];
    $password=$_POST['txt_pswd'];

    $selUser="select * from tbl_student where student_email='".$email."' and student_password='".$password."'";
    $resultUser=$Con->query($selUser);

    $selstaff="select * from tbl_staff where staff_email='".$email."' and staff_password='".$password."' and staff_status=1";
    $resultstaff=$Con->query($selstaff);

    $seladmin="select * from tbl_admin where admin_email='".$email."' and admin_password='".$password."'";
    $resultadmin=$Con->query($seladmin);

    if($rowUser=$resultUser->fetch_assoc())    
    {
        $_SESSION['uid'] =$rowUser['student_id'];
        header("location:../User/HomePage.php");
    }
    else if($rowstaff=$resultstaff->fetch_assoc())    
    {
        $_SESSION['sid'] =$rowstaff['staff_id'];
        header("location:../Staff/HomePage.php");
    }
    else if($rowadmin=$resultadmin->fetch_assoc())    
    {
        $_SESSION['aid'] =$rowadmin['admin_id'];
        header("location:../Admin/HomePage.php");
    }
    else
    {
        echo "<script>alert('Invalid email or password'); window.location='Login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | DanzEra</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        background-color: #ffffff;
        color: #343a40;
        height: 100vh;
    }

    /* Navbar/Header styling */
    .navbar-custom {
        background: #343a40;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .navbar-custom .navbar-brand {
        color: #f8f9fa;
        font-weight: bold;
        font-size: 1.6rem;
        padding: 30px 0;
    }
    .navbar-custom .nav-link {
        color: #f8f9fa !important;
        margin: 0 10px;
        font-weight: 500;
    }
    .navbar-custom .nav-link:hover {
        color: #ffc107 !important;
        transition: 0.3s;
    }

    /* Login card */
    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: calc(100vh - 80px);
    }
    .login-card {
        background: #f8f9fa;
        padding: 40px 35px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        width: 380px;
        text-align: center;
    }
    .login-card h2 {
        margin-bottom: 25px;
        color: #343a40;
        font-weight: bold;
    }
    .form-group {
        margin-bottom: 18px;
        text-align: left;
    }
    .form-group label {
        color: #343a40;
        margin-bottom: 5px;
        font-weight: 500;
    }
    .form-group input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ced4da;
        border-radius: 8px;
        font-size: 14px;
        background-color: #ffffff;
        color: #343a40;
    }
    .form-group input::placeholder {
        color: #6c757d;
    }
    .form-group input:focus {
        border-color: #ffc107;
        box-shadow: 0 0 6px rgba(255,193,7,0.5);
        outline: none;
    }
    .btn-submit {
        width: 100%;
        padding: 12px;
        background-color: #343a40;
        color: #f8f9fa;
        font-size: 16px;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 10px;
    }
    .btn-submit:hover {
        background-color: #212529;
    }
    .new-student {
        display: block;
        margin-top: 15px;
        color: #343a40;
        text-decoration: none;
        font-size: 14px;
    }
    .new-student:hover {
        color: #ffc107;
        text-decoration: underline;
    }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">
    <a class="navbar-brand" href="index.php">DanzEra</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Login Form -->
<div class="login-container">
    <div class="login-card">
        <h2>Login</h2>
        <form method="post" action="">
            <div class="form-group">
                <label for="txt_email">Email</label>
                <input type="email" name="txt_email" id="txt_email" placeholder="Enter Email" required />
            </div>
            <div class="form-group">
                <label for="txt_pswd">Password</label>
                <input type="password" name="txt_pswd" id="txt_pswd" placeholder="Enter Password" required />
            </div>
            <input type="submit" name="btn_submit" value="Login" class="btn-submit" />
            <a href="Student.php" class="new-student">Don't have an account? Register Here!</a>
        </form>
    </div>
</div>

</body>
</html>
