<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
$selQry = "SELECT * FROM tbl_student u 
           INNER JOIN tbl_place p ON u.place_id=p.place_id 
           INNER JOIN tbl_district d ON p.district_id=d.district_id 
           WHERE student_id=" . $_SESSION['uid'];
$result = $Con->query($selQry);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Profile</title>
<style>
/* Main Table Container */
.student-profile-table {
    width: 400px;
    margin: 50px auto;
    border-collapse: collapse;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #ffffff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-radius: 10px;
    overflow: hidden;
}

/* Photo Section */
.profile-photo-cell {
    text-align: center;
    background: #f8f9fa;
    padding: 20px;
}

.profile-photo {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 3px solid #ced4da; /* Replaced navy with gray accent */
    object-fit: cover;
}

/* Data Cells */
.label-cell {
    background: #343a40; /* Dark shade */
    color: #fff;
    font-weight: bold;
    padding: 12px 15px;
    width: 40%;
}

.value-cell {
    padding: 12px 15px;
    color: #343a40;
    font-size: 15px;
    background: #f8f9fa;
}

/* Action Buttons */
.actions-cell {
    text-align: center;
    background: #f8f9fa;
    padding: 15px;
}

.action-btn {
    display: inline-block;
    margin: 0 10px;
    padding: 10px 20px;
    background: #343a40; /* Dark shade */
    color: #fff;
    text-decoration: none;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid #ced4da; /* Accent border */
}

.action-btn:hover {
    background: #495057; /* Slightly lighter dark tone */
    transform: translateY(-2px);
}

/* Responsive Styling */
@media screen and (max-width: 480px) {
    .student-profile-table {
        width: 90%;
    }

    .label-cell, .value-cell {
        display: block;
        width: 100%;
        text-align: left;
        padding: 10px;
    }

    .actions-cell {
        display: flex;
        flex-direction: column;
    }

    .action-btn {
        margin: 5px 0;
    }
}
</style>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
  <table class="student-profile-table" border="1">
    <tr>
      <td colspan="2" class="profile-photo-cell">
        <img src="../Assets/Files/UserDocs/<?php echo $row['student_photo']; ?>" class="profile-photo" />
      </td>
    </tr>
    <tr>
      <td class="label-cell">Name</td>
      <td class="value-cell"><?php echo $row['student_name']?></td>
    </tr>
    <tr>
      <td class="label-cell">Email</td>
      <td class="value-cell"><?php echo $row['student_email']?></td>
    </tr>
    <tr>
      <td class="label-cell">Contact</td>
      <td class="value-cell"><?php echo $row['student_contact']?></td>
    </tr>
    <tr>
      <td class="label-cell">Address</td>
      <td class="value-cell"><?php echo $row['student_address']?></td>
    </tr>
    <tr>
      <td class="label-cell">District</td>
      <td class="value-cell"><?php echo $row['district_name']?></td>
    </tr>
    <tr>
      <td class="label-cell">Place</td>
      <td class="value-cell"><?php echo $row['place_name']?></td>
    </tr>
    <tr>
      <td colspan="2" class="actions-cell">
        <a href="EditProfile.php" class="action-btn">Edit Profile</a>
        <a href="ChangePassword.php" class="action-btn">Change Password</a>
      </td>
    </tr>
  </table>
</form>
</body>
</html>

<?php
include('Footer.php');
?>
