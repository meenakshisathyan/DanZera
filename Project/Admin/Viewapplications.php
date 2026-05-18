<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Student Applications</title>

<style>
  body {
    font-family: "Segoe UI", Arial, sans-serif;
    background-color: #f8faff;
    /* margin: 20px; */
  }

  h2 {
    text-align: center;
    color: #1e3a8a;
    font-weight: 600;
    margin-bottom: 20px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  }

  th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #e5e7eb;
  }

  th {
    background-color: #3b82f6;
    color: white;
    font-weight: 600;
    font-size: 15px;
  }

  tr:hover {
    background-color: #f0f9ff;
    transition: 0.3s;
  }

  img {
    border-radius: 8px;
    border: 2px solid #dbeafe;
  }

  video {
    border-radius: 10px;
    border: 2px solid #dbeafe;
  }

  input[type="radio"] {
    accent-color: #2563eb;
    cursor: pointer;
  }

  .action-col {
    font-weight: 500;
    color: #1e40af;
  }

  @media (max-width: 900px) {
    table, thead, tbody, th, td, tr {
      display: block;
    }
    th {
      display: none;
    }
    td {
      border: none;
      position: relative;
      padding-left: 50%;
      text-align: left;
    }
    td::before {
      content: attr(data-label);
      position: absolute;
      left: 15px;
      width: 45%;
      font-weight: 600;
      color: #2563eb;
    }
  }
</style>
</head>
<body>

<h2>Student Application List</h2>

<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <th>Sl. No</th>
      <th>User Details</th>
      <th>Application Title</th>
      <th>Application Content</th>
      <th>View Document</th>
      <th>Action</th>
    </tr>

    <?php
    $i=0;
    $selQry="select * from tbl_application ap 
              inner join tbl_student u on ap.student_id=u.student_id 
              inner join tbl_place p on u.place_id=p.place_id 
              inner join tbl_district d on p.district_id=d.district_id";
    $result=$Con->query($selQry);
    while($data=$result->fetch_assoc()) {
        $i++;
    ?>
    <tr>
      <td data-label="Sl. No"><?php echo $i ?></td>
      <td data-label="Name" style="width:180px;">
        <img src="../Assets/Files/UserDocs/<?php echo $data['student_photo'] ?>" width="80px" height="80px"/><br>
        Name : <?php echo $data['student_name'] ?><br>
        Email : <?php echo $data['student_email'] ?><br>
        Contact : <?php echo $data['student_contact'] ?><br>
        Address : <?php echo $data['student_address'] ?><br>
        District : <?php echo $data['district_name'] ?><br>
        Place : <?php echo $data['place_name'] ?><br>
      </td>
      <td data-label="Application Title"><?php echo $data['application_title']; ?></td>
      <td data-label="Application Content"><?php echo $data['application_content']?></td>
      <td data-label="View Doc">
        <?php
        if($data['application_file']){
            echo '<video controls width="160px">
                    <source src="../Assets/Files/Application/'.$data['application_file'].'" type="video/mp4">
                  </video>';
        }
        ?>
      </td>
      <td data-label="Action" class="action-col" style="width:150px;">
        <?php
        if($data['student_type']==0) {
        ?>
          <input type="radio" name="txt_type" id="txt_type" onclick="setType(1,'<?php echo $data['student_id']?>')" value="1"> Fully
          <input type="radio" name="txt_type" id="txt_type" onclick="setType(2,'<?php echo $data['student_id']?>')" value="2"> Partially
        <?php
        } else {
          if($data['student_type']==1) {
            echo "Fully<br>";
        ?>
            <input type="radio" name="txt_type" id="txt_type" onclick="setType(1,'<?php echo $data['student_id']?>')" value="1"> Fully
            <input type="radio" name="txt_type" id="txt_type" onclick="setType(2,'<?php echo $data['student_id']?>')" value="2"> Partially
        <?php
          } else if($data['student_type']==2) {
            echo "Partially<br>";
        ?>
            <input type="radio" name="txt_type" id="txt_type" onclick="setType(1,'<?php echo $data['student_id']?>')" value="1"> Fully <br>
            <input type="radio" name="txt_type" id="txt_type" onclick="setType(2,'<?php echo $data['student_id']?>')" value="2"> Partially
        <?php
          }
        }
        ?>
      </td>
    </tr>
    <?php } ?>
  </table>
</form>

<script src="../Assets/JQ/JQuery.js"></script>
<script>
  function setType(type,sid){
    var conmsg = '';
    var msg = '';
    if(type == 1) {
      conmsg = "Are you sure you want to set the student as Fully Funded?";
      msg = "Marked as Fully Funded.";
    }
    if(type == 2) {
      conmsg = "Are you sure you want to set the student as Partially Funded?";
      msg = "Marked as Partially Funded.";
    }
    var con = confirm(conmsg)
    if(con) {
      $.ajax({
        url:"../Assets/AjaxPages/AjaxSetType.php?type="+type+"&sid="+sid,
        success:function(response){
          alert(msg);
          window.location.reload();
        }
      })
    }
  }
</script>

<?php include('Footer.php'); ?>
</body>
</html>



