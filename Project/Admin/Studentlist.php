<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");

// fetch student details
$selQry = "SELECT * FROM tbl_student s inner join tbl_place p on p.place_id=s.place_id inner join tbl_district d on d.district_id=p.district_id inner join tbl_type t on t.type_id=s.type_id";
$result = $Con->query($selQry);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student List</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #ffffff;
      margin: 0;
      padding: 20px;
    }

    h2 {
      color: #007bff;
      text-align: center;
      margin-bottom: 25px;
      letter-spacing: 0.5px;
    }

    .table-container {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 15px rgba(0, 123, 255, 0.1);
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 900px;
    }

    th, td {
      padding: 12px 10px;
      text-align: center;
      border-bottom: 1px solid #e6e6e6;
    }

    th {
      background-color: #007bff;
      color: #fff;
      text-transform: uppercase;
      font-size: 14px;
      letter-spacing: 0.5px;
    }

    tr:hover {
      background-color: #f1f7ff;
      transition: 0.2s;
    }

    tr:nth-child(even) {
      background-color: #f9fbff;
    }

    td {
      color: #333;
      font-size: 14px;
    }

    img {
      border-radius: 10px;
      border: 2px solid #e1eaff;
      box-shadow: 0 2px 5px rgba(0,0,0,0.08);
    }

    @media (max-width: 768px) {
      table {
        font-size: 12px;
      }

      img {
        width: 60px;
        height: 60px;
      }
    }

  </style>
</head>
<body>

<h2>Student List</h2>

<div class="table-container">
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Address</th>
    <th>Contact</th>
    <th>Photo</th>
    <th>Place</th>
    <th>District</th>
    <th>Type</th>
  </tr>

  <?php
  if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
          ?>
          <tr>
              <td><?php echo $row["student_id"]; ?></td>
              <td><?php echo $row["student_name"]; ?></td>
              <td><?php echo $row["student_email"]; ?></td>
              <td><?php echo $row["student_address"]; ?></td>
              <td><?php echo $row["student_contact"]; ?></td>
              <td>
                  <img src="../Assets/Files/UserDocs/<?php echo $row['student_photo']; ?>" width="80" height="80">
              </td>
              <td><?php echo $row["place_name"]; ?></td>
              <td><?php echo $row["district_name"]; ?></td>
              <td><?php echo $row["type_name"]; ?></td>
          </tr>
          <?php
      }
  } else {
      echo "<tr><td colspan='9'>No Students Found</td></tr>";
  }
  ?>
</table>
</div>

</body>
</html>
<?php
include('Footer.php');
?>
