<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");

$selQry="select * from tbl_student where student_id='".$_SESSION['uid']."'";
$result=$Con->query($selQry);
$row=$result->fetch_assoc();
$studentPassword=$row['student_password'];

if(isset($_POST["btn_submit"]))
{
	$OldPassword=$_POST['txt_pswd'];
	$NewPassword=$_POST['txt_pswd2'];
	$RetypePassword=$_POST['txt_pswd3'];
	if($OldPassword==$studentPassword)
	{
	 if($OldPassword != $NewPassword)
	  {
		if($NewPassword == $RetypePassword)
		{
			$upQry="update tbl_student set student_password='".$NewPassword."' where student_id='".$_SESSION['uid']."'";
			if($Con->query($upQry))
			{
				?>
                <script>
				alert("Password Updated");
				window.location("ChangePassword.php");
				</script>
                <?php
			}
		}
	}
}
else
{
	?>
	<script>
	alert("Your Password is Incorrect");
	window.location("ChangePassword.php");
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
      <td>Old Password</td>
      <td><label for="txt_pswd"></label>
      <input type="text" name="txt_pswd" id="txt_pswd" /></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><label for="txt_pswd2"></label>
      <input type="text" name="txt_pswd2" id="txt_pswd2" /></td>
    </tr>
    <tr>
      <td>Retype Password</td>
      <td><label for="txt_pswd3"></label>
      <input type="text" name="txt_pswd3" id="txt_pswd3" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>
<?php
include('Footer.php');
?>