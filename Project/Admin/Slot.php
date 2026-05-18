<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if (isset($_POST['btn_submit'])) {
    $fromtime = $_POST['txt_fromtime'];

    $insQry = "insert into tbl_slot(slot_name)values('" . $fromtime . "')";
    if ($Con->query($insQry)) {
        ?>
        <script>
        alert("Values inserted successfully");
        window.location = "Slot.php";
        </script>
        <?php
    }
}

if (isset($_GET['did'])) {
    $delQry = "delete from tbl_slot where slot_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        ?>
        <script>
        alert("Value deleted successfully");
        window.location = "Slot.php";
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
<title>Slot Management</title>

<style>
/* Container styling inside admin content area */
.content-container {
  width: 96%;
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
  color: #d9534f;
  text-decoration: none;
  font-weight: 500;
}

.data-table a:hover {
  text-decoration: underline;
}
</style>
</head>

<body>
<div class="content-container">
  <form id="form1" name="form1" method="post" action="">
    
    <!-- Form Section -->
    <table class="form-table">
      <tr>
        <td width="20%">Slot Name</td>
        <td><input type="text" name="txt_fromtime" id="txt_fromtime" placeholder="Enter slot name" required /></td>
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
        <th>Slot Name</th>
        <th width="100">Action</th>
      </tr>

      <?php
      $i = 0;
      $SelQry = "select * from tbl_slot";
      $result = $Con->query($SelQry);
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $row['slot_name']; ?></td>
            <td><a href="Slot.php?did=<?php echo $row['slot_id']; ?>">Delete</a></td>
          </tr>
          <?php
        }
      } else {
        echo "<tr><td colspan='3' style='text-align:center; color:#777;'>No Slots Found</td></tr>";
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
