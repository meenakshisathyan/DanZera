<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if (isset($_POST['btn_submit'])) {
    $type = $_POST['txt_type'];
    $upQry = "update tbl_student set student_type='" . $type . "', student_status=1 where student_id='" . $_GET['sid'] . "'";
    if ($Con->query($upQry)) {
        ?>
        <script>
        alert("Student type added successfully");
        window.location = "VerifyStudent.php";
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
<title>Assign Student Type</title>

<style>
/* Centered container box */
.content-container {
  width: 50%;
  margin: 60px auto;
  background: #fff;
  padding: 30px 25px;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  text-align: center;
}

/* Heading */
h2 {
  font-size: 20px;
  font-weight: 600;
  color: #333;
  margin-bottom: 25px;
}

/* Table styling (compact) */
.form-table {
  margin: 0 auto;
  border-collapse: collapse;
  width: 60%;
}

.form-table td {
  padding: 12px;
  font-size: 15px;
  text-align: left;
}

/* Radio buttons styling */
input[type="radio"] {
  transform: scale(1.2);
  margin-right: 6px;
}

/* Button styling */
input[type="submit"] {
  margin-top: 20px;
  padding: 8px 25px;
  border: none;
  background-color: #007BFF;
  color: #fff;
  border-radius: 6px;
  cursor: pointer;
  font-size: 15px;
  transition: 0.3s;
}

input[type="submit"]:hover {
  background-color: #0056b3;
}
</style>
</head>

<body>
<div class="content-container">
  <h2>Assign Student Type</h2>

  <form id="form1" name="form1" method="post" action="">
    <table class="form-table">
      <tr>
        <td><strong>Type:</strong></td>
        <td>
          <label>
            <input type="radio" name="txt_type" id="Fully" value="1" required /> Fully
          </label>
          &nbsp;&nbsp;
          <label>
            <input type="radio" name="txt_type" id="Partially" value="2" /> Partially
          </label>
        </td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        </td>
      </tr>
    </table>
  </form>
</div>
</body>
</html>

<?php
include('Footer.php');
?>
