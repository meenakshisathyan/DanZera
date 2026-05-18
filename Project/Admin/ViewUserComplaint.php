<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");

if(isset($_POST["btn_submit"]))
{
  $title =$_POST["txt_title"];
  $content=$_POST['txt_content'];

  $insQry ="insert into tbl_complaint(complaint_title,complaint_content,student_id,complaint_date)
            values('".$title."','".$content."','".$_SESSION['uid']."',curdate())";
  if($Con->query($insQry))
  {
    ?>
    <script>
    alert("Record Saved");
    window.location="Complaint.php";
    </script>
    <?php
  }
}

if(isset($_GET['did']))
{
  $delQry="delete from tbl_complaint where complaint_id ='".$_GET['did']."'";
  if($Con->query($delQry))
  {
  ?>
  <script>
  alert("Record deleted");
  window.location="Complaint.php";
  </script>
  <?php
  }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Complaints</title>

<style>
  body {
    font-family: "Segoe UI", Arial, sans-serif;
    background-color: #f8faff;
    margin: 0;
    padding: 30px 0;
    display: flex;
    justify-content: center;
  }

  .container {
    width: 90%;
    max-width: 1300px;
    background: #fff;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.1);
  }

  h3 {
    color: #1d4ed8;
    border-left: 5px solid #3b82f6;
    padding-left: 10px;
    font-weight: 600;
    margin-top: 30px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    border-radius: 10px;
    overflow: hidden;
  }

  th, td {
    text-align: center;
    padding: 12px;
    border-bottom: 1px solid #e5e7eb;
  }

  th {
    background-color: #3b82f6;
    color: white;
    font-weight: 600;
    font-size: 15px;
  }

  tr:nth-child(even) {
    background-color: #f9f9f9;
  }

  tr:hover {
    background-color: #eef6ff;
    transition: 0.3s;
  }

  a {
    text-decoration: none;
    color: #2563eb;
    font-weight: 500;
  }

  a:hover {
    color: #1d4ed8;
    text-decoration: underline;
  }

  @media (max-width: 1200px) {
    .container {
      width: 95%;
      padding: 15px;
    }
  }

  @media (max-width: 900px) {
    table, thead, tbody, th, td, tr {
      display: block;
    }
    th {
      display: none;
    }
    td {
      border: none;
      position: relative;
      padding-left: 50%;
      text-align: left;
    }
    td::before {
      content: attr(data-label);
      position: absolute;
      left: 15px;
      width: 45%;
      font-weight: 600;
      color: #2563eb;
    }
  }
</style>
</head>

<body>

<div class="container">

  <h3>New Complaints</h3>
  <table>
    <tr>
      <th>S.No</th>
      <th>Student</th>
      <th>Email</th>
      <th>Title</th>
      <th>Content</th>
      <th>Date</th>
      <th>Action</th>
    </tr>
    <?php
    $i=0;
    $SelQry="select * from tbl_complaint c 
              inner join tbl_student s on c.student_id=s.student_id 
              where complaint_status='0'";
    $result=$Con->query($SelQry);
    while($row=$result->fetch_assoc())
    {
      $i++;
    ?>
    <tr>
      <td data-label="S.No"><?php echo $i?></td>
      <td data-label="Student"><?php echo $row['student_name']?></td>
      <td data-label="Email"><?php echo $row['student_email']?></td>
      <td data-label="Title"><?php echo $row['complaint_title']?></td>
      <td data-label="Content"><?php echo $row['complaint_content']?></td>
      <td data-label="Date"><?php echo $row['complaint_date']?></td>
      <td data-label="Action">
        <a href="ComplaintReply.php?did=<?php echo $row['complaint_id']?>">Reply Now</a>
      </td>
    </tr>
    <?php
    }
    ?>
  </table>

  <h3>Solved Complaints</h3>
  <table>
    <tr>
      <th>S.No</th>
      <th>Student</th>
      <th>Email</th>
      <th>Title</th>
      <th>Content</th>
      <th>Date</th>
      <th>Reply</th>
    </tr>
    <?php
    $i=0;
    $SelQry="select * from tbl_complaint c 
              inner join tbl_student s on c.student_id=s.student_id 
              where complaint_status='1'";
    $result=$Con->query($SelQry);
    while($row=$result->fetch_assoc())
    {
      $i++;
    ?>
    <tr>
      <td data-label="S.No"><?php echo $i?></td>
      <td data-label="Student"><?php echo $row['student_name']?></td>
      <td data-label="Email"><?php echo $row['student_email']?></td>
      <td data-label="Title"><?php echo $row['complaint_title']?></td>
      <td data-label="Content"><?php echo $row['complaint_content']?></td>
      <td data-label="Date"><?php echo $row['complaint_date']?></td>
      <td data-label="Reply"><?php echo $row['complaint_reply']?></td>
    </tr>
    <?php
    }
    ?>
  </table>
</div>

<?php include('Footer.php'); ?>
</body>
</html>
