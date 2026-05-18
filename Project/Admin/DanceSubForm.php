<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if (isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $amount = $_POST["txt_amount"];
    $syllabus = $_POST["txt_syllabus"];
    $danceform = $_POST["sel_danceform"];

    $photo = $_FILES['file_photo']['name'];
    $temp = $_FILES['file_photo']['tmp_name'];
    move_uploaded_file($temp, '../Assets/Files/Dance/' . $photo);

    $insQry = "insert into tbl_dancesubform(dancesubform_name,dancesubform_amount,dancesubform_syllabus,danceform_id,dancesubform_photo)
               values('" . $name . "','" . $amount . "','" . $syllabus . "','" . $danceform . "','" . $photo . "')";
    if ($Con->query($insQry)) {
        echo "<script>alert('Values inserted');</script>";
    }
}

if (isset($_GET['did'])) {
    $delQry = "delete from tbl_dancesubform where dancesubform_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Value deleted');window.location='DanceSubForm.php';</script>";
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Dance SubForm Management</title>

<style>
/* Page layout inside admin content area */
.content-container {
  width: 96%;
  margin: 20px auto;
  background: #fff;
  padding: 25px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  border-radius: 10px;
  box-sizing: border-box;
}

/* Form table styling */
.form-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 40px;
}

.form-table td {
  padding: 10px 12px;
  font-size: 15px;
}

.form-table input[type="text"],
.form-table textarea,
.form-table select {
  width: 100%;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
}

.form-table input[type="file"] {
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

.data-table img {
  width: 100px;
  height: 100px;
  border-radius: 6px;
  object-fit: cover;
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
  <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">

    <!-- Form Section -->
    <table class="form-table">
      <tr>
        <td width="20%">Name</td>
        <td><input type="text" name="txt_name" id="txt_name" required /></td>
      </tr>
      <tr>
        <td>Amount</td>
        <td><input type="text" name="txt_amount" id="txt_amount" required /></td>
      </tr>
      <tr>
        <td>Syllabus</td>
        <td><textarea name="txt_syllabus" id="txt_syllabus" rows="4" required></textarea></td>
      </tr>
      <tr>
        <td>Dance Form</td>
        <td>
          <select name="sel_danceform" id="sel_danceform" required>
            <option value="">Select Dance Form</option>
            <?php
            $danceformSel = "select * from tbl_danceform";
            $Result = $Con->query($danceformSel);
            while ($Row = $Result->fetch_assoc()) {
                ?>
                <option value="<?php echo $Row['danceform_id']; ?>">
                    <?php echo $Row['danceform_name']; ?>
                </option>
                <?php
            }
            ?>
          </select>
        </td>
      </tr>
      <tr>
        <td>Photo</td>
        <td><input type="file" name="file_photo" id="file_photo" required /></td>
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
        <th width="50">S.No</th>
        <th width="150">Name</th>
        <th width="80">Amount</th>
        <th width="150">Dance Form</th>
        <th>Syllabus</th>
        <th width="120">Photo</th>
        <th width="80">Action</th>
      </tr>

      <?php
      $i = 0;
      $SelQry = "select * from tbl_dancesubform d inner join tbl_danceform da on d.danceform_id=da.danceform_id";
      $result = $Con->query($SelQry);
      while ($row = $result->fetch_assoc()) {
          $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $row['dancesubform_name']; ?></td>
            <td><?php echo $row['dancesubform_amount']; ?></td>
            <td><?php echo $row['danceform_name']; ?></td>
            <td><?php echo $row['dancesubform_syllabus']; ?></td>
            <td><img src="../Assets/Files/Dance/<?php echo $row['dancesubform_photo']; ?>" alt="Dance Photo" /></td>
            <td><a href="DanceSubForm.php?did=<?php echo $row['dancesubform_id']; ?>">Delete</a></td>
          </tr>
          <?php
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



