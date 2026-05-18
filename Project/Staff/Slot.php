<?php
include("../Assets/Connection/Connection.php");
session_start();

// ---------- INSERT NEW ----------
if(isset($_POST['btn_submit']))
{
    $slot=$_POST['sel_slot'];
    $date=$_POST['txt_date'];
    $count=$_POST['txt_count'];

    $insQry="insert into tbl_stafftime(slot_id,slot_date,slot_count,dancesubform_id,staff_id)
             values('".$slot."','".$date."','".$count."','".$_GET['dsid']."','".$_SESSION['sid']."')";
    if($Con->query($insQry))
    {
        ?>
        <script>
        alert("Values inserted");
        window.location="Slot.php?dsid=<?php echo $_GET['dsid']?>";
        </script>
        <?php
    }
}

// ---------- DELETE ----------
if(isset($_GET['did']))
{
    $delQry="delete from tbl_stafftime where stafftime_id='".$_GET['did']."'";
    if($Con->query($delQry))
    {
    ?>
    <script>
    alert("Value deleted");
    window.location="Slot.php?dsid=<?php echo $_GET['dsid']?>";
    </script>
    <?php
    }
}

// ---------- UPDATE (Add Count) ----------
if(isset($_POST['btn_update']))
{
    $stid=$_POST['hidden_id'];
    $addCount=$_POST['txt_count'];

    $sel="select slot_count from tbl_stafftime where stafftime_id='".$stid."'";
    $res=$Con->query($sel);
    if($res->num_rows>0)
    {
        $data=$res->fetch_assoc();
        $newCount=$data['slot_count'] + $addCount;
        $updQry="update tbl_stafftime set slot_count='".$newCount."' where stafftime_id='".$stid."'";
        if($Con->query($updQry))
        {
            ?>
            <script>
            alert("Count updated successfully to <?php echo $newCount; ?>");
            window.location="Slot.php?dsid=<?php echo $_GET['dsid']?>";
            </script>
            <?php
        }
    }
}

// ---------- FETCH DATA FOR EDIT ----------
$edit_id="";
$edit_slot="";
$edit_date="";
$edit_count="";
if(isset($_GET['eid']))
{
    $edit_id=$_GET['eid'];
    $editQry="select * from tbl_stafftime where stafftime_id='".$edit_id."'";
    $editRes=$Con->query($editQry);
    if($editRes->num_rows>0)
    {
        $editData=$editRes->fetch_assoc();
        $edit_slot=$editData['slot_id'];
        $edit_date=$editData['slot_date'];
        $edit_count=$editData['slot_count'];
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Slot Management</title>
<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background-color: #fff;
        color: #343a40;
        margin: 0;
        padding: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    h2 {
        color: #343a40;
        margin-bottom: 20px;
    }

    form {
        width: 90%;
        max-width: 900px;
        background: #ffffff;
        border-radius: 10px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    table tr td {
        padding: 10px;
        border: 1px solid #ced4da;
    }

    table input[type="text"],
    table input[type="date"],
    table select {
        width: 95%;
        padding: 6px;
        border-radius: 5px;
        border: 1px solid #ced4da;
    }

    input[type="submit"] {
        background-color: #343a40;
        color: white;
        border: none;
        padding: 8px 14px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 500;
    }

    input[type="submit"]:hover {
        background-color: #212529;
    }

    .slot-table {
        margin-top: 30px;
        border: 1px solid #ced4da;
        border-radius: 8px;
        overflow: hidden;
    }

    .slot-table th {
        background-color: #f8f9fa;
        font-weight: bold;
        text-align: left;
        padding: 10px;
        border-bottom: 1px solid #ced4da;
    }

    .slot-table td {
        padding: 10px;
        border-bottom: 1px solid #ced4da;
    }

    a {
        color: #007bff;
        text-decoration: none;
        font-weight: 500;
    }

    a:hover {
        text-decoration: underline;
    }

</style>
</head>

<body>

<h2>Slot Management</h2>

<form id="form1" name="form1" method="post">
  <table>
    <tr>
      <td>Slot</td>
      <td>
      <select name="sel_slot" id="sel_slot" required>
          <option value="">--Select Slot--</option>
          <?php
          $slotSel="select * from tbl_slot";
          $slotResult=$Con->query($slotSel);
          while($slotRow=$slotResult->fetch_assoc())
          {
              $selected = ($edit_slot == $slotRow['slot_id']) ? "selected" : "";
          ?>
              <option value="<?php echo $slotRow['slot_id']?>" <?php echo $selected; ?>>
                <?php echo $slotRow['slot_name']?>
              </option>
          <?php
          }
          ?>
      </select>
      </td>
    </tr>
    <tr>
      <td>Date</td>
      <td><input type="date" name="txt_date" id="txt_date" value="<?php echo $edit_date; ?>" required /></td>
    </tr>
    <tr>
      <td>Count</td>
      <td><input type="text" name="txt_count" id="txt_count" placeholder="Enter count" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <?php
        if($edit_id!="")
        {
        ?>
            <input type="hidden" name="hidden_id" value="<?php echo $edit_id; ?>" />
            <input type="submit" name="btn_update" id="btn_update" value="Update Count" />
        <?php
        }
        else
        {
        ?>
            <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <?php
        }
        ?>
      </td>
    </tr>
  </table>

  <div class="slot-table">
  <table cellpadding="10">
    <tr>
      <th>SNO</th>
      <th>DanceForm</th>
      <th>Slot</th>
      <th>Date</th>
      <th>Count</th>
      <th>Action</th>
    </tr>
    <?php
    $i=0;
    $SelQry="select * from tbl_stafftime st 
              inner join tbl_slot s on st.slot_id = s.slot_id 
              inner join tbl_dancesubform sf on sf.dancesubform_id = st.dancesubform_id  
              where st.staff_id='".$_SESSION['sid']."' 
              and st.dancesubform_id='".$_GET['dsid']."'";
    $result=$Con->query($SelQry);
    while($row=$result->fetch_assoc())
    {
        $i++;
    ?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $row['dancesubform_name']?> </td>
      <td><?php echo $row['slot_name']?> </td>
      <td><?php echo $row['slot_date']?> </td>
      <td><?php echo $row['slot_count'];?></td>
      <td>
        <a href="Slot.php?eid=<?php echo $row['stafftime_id']?>&dsid=<?php echo $_GET['dsid']?>">Update</a> |
        <a href="Slot.php?did=<?php echo $row['stafftime_id']?>&dsid=<?php echo $_GET['dsid']?>">Delete</a>
      </td>
    </tr>
    <?php
    }
    ?>
  </table>
  </div>
</form>
</body>
</html>

