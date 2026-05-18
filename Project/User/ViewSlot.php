<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");

$selQry="select * from tbl_student u 
         inner join tbl_place p on u.place_id = p.place_id 
         inner join tbl_district d on p.district_id = d.district_id 
         where u.student_id = ".$_SESSION['uid'];
$result=$Con->query($selQry);
$row=$result->fetch_assoc();
$place=$row['place_id'];

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Slots</title>

<style>
/* TABLE DESIGN */
table {
    width: 60%;
    margin: 30px auto;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 8px;
    overflow: hidden;
    font-family: Arial, sans-serif;
    font-size: 14px;
    box-shadow: 0px 2px 10px rgba(0,0,0,0.15);
}

table th {
    background: #343a40;
    color: #fff;
    padding: 12px;
    font-weight: bold;
    text-align: center;
}

table td {
    padding: 10px;
    text-align: center;
    border: 1px solid #d7d7d7;
}

table tr:nth-child(even) {
    background: #f5f5f5;
}

table tr:hover {
    background: #e4e4e4;
}

/* Request Button */
.req-btn {
    background: #343a40;
    padding: 6px 12px;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    display: inline-block;
    transition: 0.2s;
}

.req-btn:hover {
    background: #1f2327;
}
</style>

</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <th>Sl No</th>
      <th>Slot</th>
      <th>Date</th>
      <th>Action</th>
    </tr>

    <?php
    $i = 0;

    $sel = "SELECT * 
            FROM tbl_stafftime st
            INNER JOIN tbl_slot s ON s.slot_id = st.slot_id
            INNER JOIN tbl_dancesubform d ON d.dancesubform_id = st.dancesubform_id
            INNER JOIN tbl_staff sf ON sf.staff_id = st.staff_id
            WHERE st.dancesubform_id = '".(int)$_GET['did']."'";

    $res = $Con->query($sel);

    if(!$res){
        echo "<tr><td colspan='4'>SQL Error: ".$Con->error."</td></tr>";
    } else {
        while($data = $res->fetch_assoc()) {
            $i++;
    ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $data['slot_name']; ?></td>
          <td><?php echo $data['slot_date']; ?></td>
          <td>
              <a class='req-btn' href="#" 
                 onclick="Booking(<?php echo $data['slot_id']?>,<?php echo $_GET['did']?>,<?php echo $data['staff_id']?>)">
                 Request
              </a>
          </td>
        </tr>
    <?php
        }
    }
    ?>

  </table>
</form>
</body>
</html>

<script src="../Assets/JQ/JQuery.js"></script>

<script>
function Booking(sid, did, staffid) {
    $.ajax({
        url:"../Assets/AjaxPages/Ajaxbooking.php?sid=" + sid + "&did=" + did + "&staffid=" + staffid,
        success:function(response){
            alert(response);
        }
    })
}
</script>

<?php
include('Footer.php');
?>
