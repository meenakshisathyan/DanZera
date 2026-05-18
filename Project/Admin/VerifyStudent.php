<?php
include("../Assets/Connection/Connection.php");
include("Header.php");


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>SlNO</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Address</td>
      <td>Photo</td>
      <td>District</td>
      <td>Place</td>
    </tr>
    <?php
	$i=0;
$selQry="select* from tbl_student u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id ";
$result=$Con->query($selQry);
while($data=$result->fetch_assoc())
{
	$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['student_name'] ?></td>
      <td><?php echo $data['student_email'] ?></td>
      <td><?php echo $data['student_contact'] ?></td>
      <td><?php echo $data['student_address'] ?></td>
      <td><img src="../Assets/Files/UserDocs/<?php echo $data['student_photo'] ?>" width="100px" height="100px"/></td>
      <td><?php echo $data['district_name'] ?></td>
      <td><?php echo $data['place_name'] ?></td>
      </td>
    </tr>
    <?php 
}
	?>
  </table>
</form>
</body>
</html>
<?php
include('Footer.php');
?>