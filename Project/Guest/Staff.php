<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
    $name=$_POST['txt_name'];
    $email=$_POST['txt_email'];
    $contact=$_POST['txt_contact'];
    $address=$_POST['txt_address'];
    $place=$_POST['select_place'];
    $password=$_POST['txt_password'];
    
    $photo=$_FILES['file_photo']['name'];
    $temp=$_FILES['file_photo']['tmp_name'];
    move_uploaded_file($temp,'../Assets/Files/UserDocs/'.$photo);
    
    $SelS="select * from tbl_student where student_email='".$email."'";
    $resS=$Con->query($SelS);
    
    $SelSt="select * from tbl_staff where staff_email='".$email."'";
    $resSt=$Con->query($SelSt);
    
    if($resS->num_rows>0 || $resSt->num_rows>0)
    {
        ?>
        <script>
            alert("Email Already Exist");
        </script>
        <?php
    }
    else
    {
        $insQry="insert into tbl_staff(staff_name,staff_email,staff_contact,staff_address,staff_photo,staff_password,place_id)
                 values('".$name."','".$email."','".$contact."','".$address."','".$photo."','".$password."','".$place."')";
    
        if($Con->query($insQry))
        {
            ?>
            <script>
            alert("Registered successfully");
            </script>
            <?php
        }
    }
}
if(isset($_GET['did']))
{
    $delQry="delete from tbl_staff where staff_id='".$_GET['did']."'";
    if($Con->query($delQry))
    {
    ?>
    <script>
    alert("Value deleted");
    window.location="Staff.php";
    </script>
    <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Registration | DanzEra</title>

<style>
    body {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background-color: #ffffff;
        margin: 0;
        padding: 0;
    }

    /* Top Navbar */
    .navbar {
        background-color: #343a40;
        height: 70px;
        width: 100%;
        position: fixed;
        top: 0;
        left: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 40px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        z-index: 1000;
    }

    .navbar h1 {
        color: #ffffff;
        font-size: 1.7rem;
        font-weight: 700;
        margin: 0;
        letter-spacing: 1px;
    }

    .navbar a {
        color: #f8f9fa;
        text-decoration: none;
        font-weight: 500;
        margin-left: 20px;
        transition: 0.3s;
    }

    .navbar a:hover {
        color: #adb5bd;
    }

    /* Container */
    .container {
        width: 100%;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #fff;
        padding-top: 90px; /* space for navbar */
        box-sizing: border-box;
    }

    .form-card {
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 420px;
        padding: 30px 40px;
    }

    /* Heading (Matched with Student Registration style) */
    h2 {
        text-align: center;
        color: #343a40;
        margin-bottom: 25px;
        font-size: 28px;   /* same size */
        font-weight: 700;  /* bold */
        letter-spacing: 0.5px;
    }

    label {
        color: #343a40;
        font-weight: 500;
        display: block;
        margin-bottom: 5px;
    }

    input[type="text"],input[type="email"], input[type="file"], textarea, select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 14px;
    }

    textarea {
        resize: none;
    }

    input[type="submit"], input[type="reset"] {
        width: 48%;
        padding: 10px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    input[type="submit"] {
        background-color: #343a40;
        color: #fff;
    }

    input[type="submit"]:hover {
        background-color: #212529;
    }

    input[type="reset"] {
        background-color: #f8f9fa;
        color: #343a40;
        border: 1px solid #343a40;
    }

    input[type="reset"]:hover {
        background-color: #e9ecef;
    }

    .btn-group {
        display: flex;
        justify-content: space-between;
    }
</style>

<script src="../Assets/JQ/JQuery.js"></script>
<script>
    function getPlace(did)
    {
        $.ajax({
            url:"../Assets/AjaxPages/AjaxPlace.php?did="+did,
            success:function(response){
                $('#select_place').html(response);
            }
        })
    }
</script>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
  <h1>DanzEra</h1>
  <div>
    <a href="../index.php">Home</a>
    <a href="Login.php">Login</a>
  </div>
</div>

<!-- Form Container -->
<div class="container">
  <div class="form-card">
    <h2>Staff Registration</h2>
    <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
        <label for="txt_name">Name</label>
        <input type="text" name="txt_name" id="txt_name" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" required>

        <label for="txt_email">Email</label>
        <input type="email" name="txt_email" id="txt_email" required>

        <label for="txt_contact">Contact</label>
        <input type="text" name="txt_contact" id="txt_contact" pattern="[7-9]{1}[0-9]{9}" 
                title="Phone number with 7-9 and remaing 9 digit with 0-9" required>

        <label for="txt_address">Address</label>
        <textarea name="txt_address" id="txt_address" rows="3" required></textarea>

        <label for="select_district">District</label>
        <select name="select_district" id="select_district" onChange="getPlace(this.value)" required>
            <option value="">--- Select District ---</option>
            <?php
            $districtSel="select * from tbl_district";
            $disResult=$Con->query($districtSel);
            while($disRow=$disResult->fetch_assoc())
            {
            ?>
                <option value="<?php echo $disRow['district_id']?>"><?php echo $disRow['district_name']?></option>
            <?php
            }
            ?>
        </select>

        <label for="select_place">Place</label>
        <select name="select_place" id="select_place" required>
            <option value="">--- Select Place ---</option>
        </select>

        <label for="file_photo">Photo</label>
        <input type="file" name="file_photo" id="file_photo" required>

        <label for="txt_password">Password</label>
        <input type="text" name="txt_password" id="txt_password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required>

        <div class="btn-group">
            <input type="submit" name="btn_submit" id="btn_submit" value="Submit">
            <input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel">
        </div>
    </form>
  </div>
</div>

</body>
</html>
