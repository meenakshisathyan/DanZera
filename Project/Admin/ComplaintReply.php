<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
if(isset($_POST["btn_submit"]))
{

$content=$_POST['txt_reply'];

$insQry ="update tbl_complaint set complaint_reply='$content',complaint_status='1' where complaint_id='".$_GET["did"]."'";
	if($Con->query($insQry))
	  {
		?>
		<script>
		alert("Reply Given");
		window.location="ViewUserComplaint.php";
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
  <table width="219" height="85" border="1">
    <tr>
      <td>Reply</td>
      <td><label for="txt_district"></label>
      
   <textarea name="txt_reply" rows="2" cols="25"></textarea>
      
    
    </tr>
    <tr>
     <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  </form>
  
  
</body>
</html>
<?php
include('Footer.php');
?>