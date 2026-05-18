<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
if(isset($_GET['aid']))
{
  $upQry="update tbl_staff set staff_status=1 where staff_id='".$_GET['aid']."' ";
  if($Con->query($upQry))
  {
    ?>
    <script>
      alert("Accepted");
      window.location="ViewStaff.php";
    </script>
    <?php
  }
}

if(isset($_GET['rid']))
{
  $upQry="update tbl_staff set staff_status=2 where staff_id='".$_GET['rid']."' ";
  if($Con->query($upQry))
  {
    ?>
    <script>
      alert("Rejected");
      window.location="ViewStaff.php";
    </script>
    <?php
  }
}
	
?>
	
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>

   
</body>
</html>


  <p>&nbsp;</p>
  <h3>Staff List</h3>
  <table width="200" border="1">
    <tr>
      <td>SNO</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Address</td>
      <td>District</td>
      <td>Place</td>
      <td>Photo</td>
      <td>Action</td>
    </tr>
     <?php
	$i=0;
	$SelQry="select * from tbl_staff s inner join tbl_place p on s.place_id = p.place_id inner join tbl_district d on p.district_id = d.district_id where s.staff_status=0";
	$result=$Con->query($SelQry);
	while($row=$result->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $row['staff_name']?></td>
      <td><?php echo $row['staff_email']?></td>
      <td><?php echo $row['staff_contact']?></td>
      <td><?php echo $row['staff_address']?></td>
      <td><?php echo $row['district_name']?></td>
      <td><?php echo $row['place_name']?></td>
     <td><img src="../Assets/Files/UserDocs/<?php echo $row['staff_photo']?>" width="50" height="50" /></td>
     <td>
      <a href="ViewStaff.php?aid=<?php echo $row['staff_id']  ?>">Accept</a>||
      <a href="ViewStaff.php?rid=<?php echo $row['staff_id']  ?>">Reject</a>
     </td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>

  <h3>Accepted Staff List</h3>
  <table width="200" border="1">
    <tr>
      <td>SNO</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Address</td>
      <td>District</td>
      <td>Place</td>
      <td>Photo</td>
      <td>Action</td>
    </tr>
     <?php
	$i=0;
	$SelQry="select * from tbl_staff s inner join tbl_place p on s.place_id = p.place_id inner join tbl_district d on p.district_id = d.district_id where s.staff_status=1";
	$result=$Con->query($SelQry);
	while($row=$result->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $row['staff_name']?></td>
      <td><?php echo $row['staff_email']?></td>
      <td><?php echo $row['staff_contact']?></td>
      <td><?php echo $row['staff_address']?></td>
      <td><?php echo $row['district_name']?></td>
      <td><?php echo $row['place_name']?></td>
     <td><img src="../Assets/Files/UserDocs/<?php echo $row['staff_photo']?>" width="50" height="50" /></td>
     <td>
      <a href="ViewStaff.php?rid=<?php echo $row['staff_id']  ?>">Reject</a>
     </td>
    </tr>
    <?php
	}
	?>
  </table>


  <h3>Rejected Staff List</h3>
  <table width="200" border="1">
    <tr>
      <td>SNO</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Address</td>
      <td>District</td>
      <td>Place</td>
      <td>Photo</td>
      <td>Action</td>
    </tr>
     <?php
	$i=0;
	$SelQry="select * from tbl_staff s inner join tbl_place p on s.place_id = p.place_id inner join tbl_district d on p.district_id = d.district_id where s.staff_status=2";
	$result=$Con->query($SelQry);
	while($row=$result->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $row['staff_name']?></td>
      <td><?php echo $row['staff_email']?></td>
      <td><?php echo $row['staff_contact']?></td>
      <td><?php echo $row['staff_address']?></td>
      <td><?php echo $row['district_name']?></td>
      <td><?php echo $row['place_name']?></td>
     <td><img src="../Assets/Files/UserDocs/<?php echo $row['staff_photo']?>" width="50" height="50" /></td>
     <td>
      <a href="ViewStaff.php?aid=<?php echo $row['staff_id']  ?>">Accept</a>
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