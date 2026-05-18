<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dance Forms</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #ffffff;
        color: #343a40;
        
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    table, th, td {
        border: 1px solid #343a40;
    }

    th, td {
        padding: 12px 10px;
        text-align: center;
        font-size: 15px;
    }

    th {
        background-color: #343a40;
        color: #fff;
    }

    a {
        color: #343a40;
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }

    /* Larger passport-size photos */
    .dance-photo {
        width: 120px;
        height: 160px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #343a40;
    }

    /* Responsive for smaller screens */
    @media screen and (max-width: 768px) {
        .dance-photo {
            width: 90px;
            height: 120px;
        }

        th, td {
            font-size: 13px;
            padding: 8px;
        }
    }
</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <th>SNO</th>
      <th>Photo</th>
      <th>Name</th>
      <th>DanceForm</th>
      <th>Syllabus</th>
      <th>Action</th>
    </tr>
    <?php 
    $i=0;
    $selQry="select * from tbl_dancesubform d inner join tbl_danceform df on d.danceform_id= df.danceform_id";
    $result=$Con->query($selQry);
    while($row=$result->fetch_assoc())
    {
        $i++;
    ?>
    <tr>
      <td><?php echo $i?></td>
      <td><img src="../Assets/Files/Dance/<?php echo $row['dancesubform_photo'];?>" class="dance-photo" /></td>
      <td><?php echo $row['dancesubform_name']?></td>
      <td><?php echo $row['danceform_name']?></td>
      <td><?php echo $row['dancesubform_syllabus'];?></td>
      <td>
      <a href="Slot.php?dsid=<?php echo $row['dancesubform_id']?>">Add Timing</a>
      </td>
    </tr>
    <?php
    }
    ?>
  </table>
</form>
</body>
</html>
<?php
include('Footer.php');
?>


