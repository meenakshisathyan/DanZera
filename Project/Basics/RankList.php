<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="254" height="285" border="1">
    <tr>
      <td width="102"><p>First name</p></td>
      <td width="136"><label for="txt_fname"></label>
      <input type="text" name="txt_fname" id="txt_fname" /></td>
    </tr>
    <tr>
      <td>Last name</td>
      <td><label for="txt_lname"></label>
      <input type="text" name="txt_lname" id="txt_lname" /></td>
    </tr>
    <tr>
      <td>Gender</td>
      <td><input type="radio" name="radio" id="gender_male" value="gender_male" />
        Male 
          <input type="radio" name="radio" id="gender_female" value="gender_female" />
          <label for="gender_female">Female</label></td>
    </tr>
    <tr>
      <td>Department</td>
      <td><label for="select_department"></label>
        <select name="select_department" id="select_department">
          <option>select</option>
          <option>BCA</option>
          <option>BCOM</option>
          <option>BTTM</option>
          <option>BVOC</option>
          <option>BA</option>
      </select></td>
    </tr>
    <tr>
      <td>Mark 1</td>
      <td><label for="txt_mark1"></label>
      <input type="text" name="txt_mark1" id="txt_mark1" /></td>
    </tr>
    <tr>
      <td>Mark 2</td>
      <td><label for="txt_mark2"></label>
      <input type="text" name="txt_mark2" id="txt_mark2" /></td>
    </tr>
    <tr>
      <td>Mark 3</td>
      <td><label for="txt_mark3"></label>
      <input type="text" name="txt_mark3" id="txt_mark3" /></td>
    </tr>
    <tr>
      <td height="27" colspan="2"><div align="center">
        <input type="submit" name="submit" id="submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>