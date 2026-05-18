<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");

if(isset($_POST["btn_submit"]))
{
    $title = $_POST["txt_title"];
    $content = $_POST['txt_content'];

    $insQry = "insert into tbl_complaint(complaint_title,complaint_content,student_id,complaint_date) 
               values('".$title."','".$content."','".$_SESSION['uid']."',curdate())";
    if($Con->query($insQry))
    {
        echo "<script>alert('Record Saved'); window.location='Complaint.php';</script>";
    }
}

if(isset($_GET['did']))
{
    $delQry = "delete from tbl_complaint where complaint_id ='".$_GET['did']."'";
    if($Con->query($delQry))
    {
        echo "<script>alert('Record Deleted'); window.location='Complaint.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Complaint Portal</title>
<style>
    .body {
        font-family: 'Poppins', sans-serif;
        background: #f2f6fc;
        margin: 0;
        padding: 30px;
    }
    .containerx {
        width: 90%;
        max-width: 900px;
        margin: auto;
        background: #fff;
        padding: 25px 40px;
        border-radius: 12px;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 25px;
        font-size: 26px;
        letter-spacing: 1px;
    }
    form {
        margin-bottom: 30px;
    }
    label {
        font-weight: 600;
        color: #333;
    }
    input[type=text], textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        margin-top: 5px;
        margin-bottom: 15px;
        transition: 0.3s;
    }
    input[type=text]:focus, textarea:focus {
        border-color: #007bff;
        outline: none;
        box-shadow: 0 0 5px rgba(0,123,255,0.4);
    }
    input[type=submit] {
        background: #007bff;
        color: white;
        padding: 10px 25px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 15px;
        transition: 0.3s;
    }
    input[type=submit]:hover {
        background: #0056b3;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: center;
        font-size: 14px;
    }
    th {
        background: #007bff;
        color: white;
    }
    tr:nth-child(even) {
        background: #f9f9f9;
    }
    a {
        color: #e63946;
        text-decoration: none;
        font-weight: 600;
    }
    a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
<div class="body">
  
<div class="containerx">
    <h2>📢 Student Complaint Portal</h2>

    <form id="form1" name="form1" method="post" action="">
        <label for="txt_title">Complaint Title</label>
        <input type="text" name="txt_title" id="txt_title" placeholder="Enter complaint title" required />

        <label for="txt_content">Complaint Content</label>
        <textarea name="txt_content" id="txt_content" cols="45" rows="5" placeholder="Describe your issue..." required></textarea>

        <div style="text-align:center;">
            <input type="submit" name="btn_submit" id="btn_submit" value="Submit Complaint" />
        </div>
    </form>

    <h3 style="text-align:center; color:#333;">Your Complaints</h3>
    <table>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Content</th>
            <th>Date</th>
            <th>Reply</th>
            <th>Action</th>
        </tr>
        <?php
        $i=0;
        $SelQry="select * from tbl_complaint where student_id='".$_SESSION['uid']."'";
        $result=$Con->query($SelQry);
        if($result->num_rows > 0){
            while($row=$result->fetch_assoc()){
                $i++;
        ?>
        <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $row['complaint_title'] ?></td>
            <td><?php echo $row['complaint_content'] ?></td>
            <td><?php echo $row['complaint_date'] ?></td>
            <td><?php echo ($row['complaint_reply']!='') ? $row['complaint_reply'] : 'Pending'; ?></td>
            <td><a href="Complaint.php?did=<?php echo $row['complaint_id']?>">🗑 Delete</a></td>
        </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='6'>No complaints submitted yet.</td></tr>";
        }
        ?>
    </table>
</div>

</div>
</body>
</html>

<?php include('Footer.php'); ?>
