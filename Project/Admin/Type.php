<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$type = "";
$eid = 0;

if (isset($_POST["btn_submit"])) {
  $type = $_POST["txt_type"];
  $eid = $_POST["txt_eid"];

  if ($eid == 0) {
    $insQry = "insert into tbl_type(type_name)values('" . $type . "')";
    if ($Con->query($insQry)) {
      ?>
      <script>
      alert("Values inserted successfully");
      window.location="Type.php";
      </script>
      <?php
    }
  } else {
    $upQry = "update tbl_type set type_name='" . $type . "' where type_id='" . $eid . "'";
    if ($Con->query($upQry)) {
      ?>
      <script>
      alert("Value updated successfully");
      window.location="Type.php";
      </script>
      <?php
    }
  }
}

if (isset($_GET['did'])) {
  $delQry = "delete from tbl_type where type_id='" . $_GET['did'] . "'";
  if ($Con->query($delQry)) {
    ?>
    <script>
    alert("Value deleted successfully");
    window.location="Type.php";
    </script>
    <?php
  }
}

if (isset($_GET['eid'])) {
  $editSel = "Select * from tbl_type where type_id='" . $_GET['eid'] . "'";
  $editResult = $Con->query($editSel);
  $editRow = $editResult->fetch_assoc();
  $type = $editRow['type_name'];
  $eid = $editRow['type_id'];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Type Management</title>

<style>
/* Page container inside the admin content area */
.content-container {
  width: 60%;
  margin: 20px auto;
  background: #fff;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  box-sizing: border-box;
}

/* Form table */
.form-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 35px;
}

.form-table td {
  padding: 10px 12px;
  font-size: 15px;
}

.form-table input[type="text"] {
  width: 100%;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
}

.form-table input[type="submit"] {
  padding: 8px 20px;
  border: none;
  border-radius: 6px;
  background-color: #007BFF;
  color: white;
  cursor: pointer;
  font-size: 15px;
  transition: background-color 0.3s;
}

.form-table input[type="submit"]:hover {
  background-color: #0056b3;
}

/* Data table styling */
.data-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}

.data-table th, .data-table td {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: left;
  vertical-align: middle;
}

.data-table th {
  background-color: #f2f2f2;
  font-weight: bold;
}

.data-table a {
  color: #007BFF;
  text-decoration: none;
  font-weight: 500;
  margin-right: 10px;
}

.data-table a:hover {
  text-decoration: underline;
}

.data-table tr:nth-child(even) {
  background-color: #f9f9f9;
}
</style>
</head>

<body>
<div class="content-container">
  <form id="form1" name="form1" method="post" action="">
    
    <!-- Form Section -->
    <table class="form-table">
      <tr>
        <td width="20%">Type</td>
        <td>
          <input type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid ?>" />
          <input type="text" name="txt_type" id="txt_type" value="<?php echo $type ?>" placeholder="Enter type name" required />
        </td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        </td>
      </tr>
    </table>

    <!-- Data Table Section -->
    <table class="data-table">
      <tr>
        <th width="60">S.No</th>
        <th>Type</th>
        <th width="150">Action</th>
      </tr>

      <?php
      $i = 0;
      $SelQry = "select * from tbl_type";
      $result = $Con->query($SelQry);
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $row['type_name']; ?></td>
            <td>
              <a href="Type.php?eid=<?php echo $row['type_id']; ?>">Edit</a>
              <a href="Type.php?did=<?php echo $row['type_id']; ?>">Delete</a>
            </td>
          </tr>
          <?php
        }
      } else {
        echo "<tr><td colspan='3' style='text-align:center; color:#777;'>No Types Found</td></tr>";
      }
      ?>
    </table>

  </form>
</div>
</body>
</html>

<?php
include('Footer.php');
?>
