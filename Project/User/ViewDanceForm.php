<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Dance Form List</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <!-- Container with reduced margins and centered -->
  <div style="margin: 10px auto 20px auto; max-width: 1200px; overflow-x: auto;">
    <table border="1" width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse;">
      <!-- Header row -->
      <tr style="font-weight: bold; font-size: 16px;">
        <td>SNO</td>
        <td>Name</td>
        <td>DanceForm</td>
        <td width="70">Amount</td>
        <td>Syllabus</td>
        <td width="150">Photo</td>
        <td>Action</td>
      </tr>
      <?php 
      $i = 0;
      $selQry = "select * from tbl_dancesubform d inner join tbl_danceform df on d.danceform_id= df.danceform_id";
      $result = $Con->query($selQry);
      while($row = $result->fetch_assoc())
      {
          $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $row['dancesubform_name']; ?></td>
        <td><?php echo $row['danceform_name']; ?></td>
        <td><?php echo $row['dancesubform_amount']; ?></td>
        <td><?php echo $row['dancesubform_syllabus']; ?></td>
        <td style="text-align: center;">
          <img src="../Assets/Files/Dance/<?php echo $row['dancesubform_photo']; ?>" 
               width="150" height="150" style="object-fit: cover; border-radius: 5px;" />
        </td>
        <td>
          <a href="ViewSlot.php?did=<?php echo $row['dancesubform_id']; ?>">ViewSlot</a>
        </td>
      </tr>
      <?php
      }
      ?>
    </table>
  </div>
</form>
</body>
</html>

<?php
include('Footer.php');
?>

