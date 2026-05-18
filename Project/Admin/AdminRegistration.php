<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$password=$_POST['txt_password'];
	$insQry="insert into tbl_admin(admin_name,admin_email,admin_password) values('".$name."','".$email."','".$password."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert ("data inserted");
		window.location="AdminRegistration.php";
		</script>
        <?php
	}
        

}
if(isset($_GET['did']))
{
	$delQry="delete from tbl_admin where admin_id =".$_GET['did'];
	if($Con->query($delQry))
	{
		?>
        <script>
        alert("value deleted");
		window.location="AdminRegistration.php";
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
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="txt_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" height="65" border="1">
    <tr>
      <td width="43">SLNO</td>
      <td width="44">Name</td>
      <td width="42">Email</td>
      <td width="43">Action</td>
    </tr>
    <?php
	$i=0;
	$Selqry="select * from tbl_admin";
	$result=$Con->query($Selqry);
	while($row=$result->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $row['admin_name']?></td>
      <td><?php echo $row['admin_email']?></td>
      <td><a href="AdminRegistration.php?did=<?php echo $row['admin_id']?>">delete</a></td>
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