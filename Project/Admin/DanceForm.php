<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if(isset($_POST["btn_submit"]))
{
  $danceform = $_POST["txt_danceform"];
  $insQry = "insert into tbl_danceform(danceform_name)values('".$danceform."')";
  if($Con->query($insQry))
  {
    ?>
    <script>
    alert("Dance Form Added");
    window.location="DanceForm.php";
    </script>
    <?php
  }
}

if(isset($_GET['did']))
{
  $delQry="delete from tbl_danceform where danceform_id='".$_GET['did']."'";
  if($Con->query($delQry))
  {
    ?>
    <script>
    alert("Dance Form Deleted");
    window.location="DanceForm.php";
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
<title>Dance Form</title>

<style>
  body {
    font-family: "Segoe UI", Arial, sans-serif;
    background-color: #f8faff;
    margin: 0;
    padding: 25px;
  }

  .content-box {
    margin-left: 270px; /* sidebar space */
    padding: 20px 25px;
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    width: fit-content;
  }

  h3 {
    color: #1e40af;
    font-weight: 600;
    margin-bottom: 20px;
  }

  .form-table {
    border-collapse: collapse;
    background-color: #f9fbff;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 25px;
  }

  .form-table td {
    padding: 10px;
    font-size: 15px;
  }

  .form-table input[type="text"] {
    width: 250px;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    outline: none;
  }

  .form-table input[type="text"]:focus {
    border-color: #3b82f6;
  }

  .btn-submit {
    background-color: #2563eb;
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
  }

  .btn-submit:hover {
    background-color: #1d4ed8;
  }

  table.data-table {
    border-collapse: collapse;
    width: 400px;
  }

  .data-table th, .data-table td {
    border: 1px solid #e2e8f0;
    text-align: center;
    padding: 10px;
  }

  .data-table th {
    background-color: #3b82f6;
    color: white;
    font-weight: 600;
    font-size: 14px;
  }

  .data-table tr:nth-child(even) {
    background-color: #f9fafb;
  }

  .data-table tr:hover {
    background-color: #eef6ff;
  }

  a {
    color: #dc2626;
    font-weight: 500;
    text-decoration: none;
  }

  a:hover {
    text-decoration: underline;
  }
</style>
</head>

<body>
<div class="content-box">
  <h3>Manage Dance Forms</h3>

  <form id="form1" name="form1" method="post" action="">
    <table class="form-table">
      <tr>
        <td><strong>Dance Form</strong></td>
        <td><input type="text" name="txt_danceform" id="txt_danceform" required /></td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn-submit" />
        </td>
      </tr>
    </table>
  </form>

  <table class="data-table">
    <tr>
      <th>S.No</th>
      <th>Dance Form</th>
      <th>Action</th>
    </tr>
    <?php
    $i = 0;
    $SelQry="select * from tbl_danceform";
    $result=$Con->query($SelQry);
    while($row=$result->fetch_assoc()) {
      $i++;
    ?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $row['danceform_name']?></td>
      <td><a href="DanceForm.php?did=<?php echo $row['danceform_id']?>">Delete</a></td>
    </tr>
    <?php } ?>
  </table>
</div>

<?php include('Footer.php'); ?>
</body>
</html>
