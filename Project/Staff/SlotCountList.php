<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Staff Slots</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    padding: 0;
}

/* Table Container */
.table-container {
    width: 90%;
    max-width: 900px;
    margin: 50px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    padding: 20px;
}

/* Table Styling */
.staff-slot-table {
    width: 100%;
    border-collapse: collapse;
}

.staff-slot-table th, .staff-slot-table td {
    padding: 12px 15px;
    text-align: left;
}

.staff-slot-table th {
    background-color: #343a40; /* Dark shade header */
    color: #fff;
    font-weight: bold;
}

.staff-slot-table td {
    background-color: #e9f7fa; /* Light contrast background */
    color: #343a40;
    border-bottom: 1px solid #dee2e6;
}

.staff-slot-table tr:nth-child(even) td {
    background-color: #d1ecf1; /* Slightly darker row for zebra effect */
}

/* Action Link Button */
.action-link {
    display: inline-block;
    padding: 6px 12px;
    background-color: #17a2b8; /* Teal accent */
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.action-link:hover {
    background-color: #138496; /* Darker teal on hover */
    transform: translateY(-2px);
}

/* Responsive Table */
@media screen and (max-width: 768px) {
    .staff-slot-table th, .staff-slot-table td {
        padding: 10px;
        font-size: 14px;
    }
}
</style>
</head>
<body>

<div class="table-container">
    <table class="staff-slot-table" border="1">
        <tr>
            <th>SNO</th>
            <th>Dance Form</th>
            <th>Slot</th>
            <th>Count</th>
            <th>Action</th>
        </tr>
        <?php
        $i=0;
        $SelQry="SELECT * FROM tbl_stafftime st 
                 INNER JOIN tbl_slot s ON st.slot_id = s.slot_id 
                 INNER JOIN tbl_dancesubform sf ON sf.dancesubform_id = st.dancesubform_id  
                 WHERE staff_id='".$_SESSION['sid']."'";
        $result=$Con->query($SelQry);
        while($row=$result->fetch_assoc())
        {
            $i++;
        ?>
        <tr>
            <td><?php echo $i?></td>
            <td><?php echo $row['dancesubform_name']?></td>
            <td><?php echo $row['slot_name']?></td>
            <td><?php echo $row['slot_count']?></td>
            <td><a href="Slot.php?did=<?php echo $row['slot_id']?>" class="action-link">Delete</a></td>
        </tr>
        <?php
        }
        ?>
    </table>
</div>

</body>
</html>

<?php
include('Footer.php');
?>
