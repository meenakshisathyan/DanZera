<?php
$result="";
$num1=$_POST["txt_num1"];
$num2=$_POST["txt_num2"];
if(isset($_POST["+"]))
{

$result = $num1+$num2;
}
if(isset($_POST["-"]))
{

$result = $num1-$num2;
}
if(isset($_POST["*"]))
{

$result = $num1*$num2;
}
if(isset($_POST["/"]))
{

$result = $num1/$num2;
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
  <table width="271" height="168" border="1">
    <tr>
      <td><label for="txt_num1"></label>
      Number 1</td>
      <td><label for="txt_num2"></label>
      <input type="text" name="txt_num1" id="txt_num2" /></td>
    </tr>
    <tr>
      <td>Number2</td>
      <td><label for="txt_num3"></label>
      <input type="text" name="txt_num2" id="txt_num3" /></td>
    </tr>
    <tr>
      <td colspan="2"><input type="submit" name="+" id="button" value="+" />        <label for="+">
        <input type="submit" name="-" id="button2" value="-" />
        <input type="submit" name="*" id="button3" value="*" />
      </label>
      <label for="textfield"></label>
      <input type="submit" name="/" id="button4" value="/" /></td>
    </tr>
    <tr>
      <td align="center">Result</td>
      <td><?php echo $result; ?></td>
    </tr>
  </table>
</form>
</body>
</html>