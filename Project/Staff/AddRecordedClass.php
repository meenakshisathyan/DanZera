<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Header.php");

// Handle form submission
if(isset($_POST['submit'])){
    $title = $_POST['recordedclass_title'];
    $description = $_POST['recordedclass_description'];
    $staff_id = $_SESSION['sid'];

    // Handle file upload
    $video = $_FILES['recordedclass_file']['name'];
    $tempname = $_FILES['recordedclass_file']['tmp_name'];
    move_uploaded_file($tempname, "../Assets/RecordedClass/" . $video);

    $insert = "INSERT INTO tbl_recordedclass(recordedclass_title, recordedclass_description, recordedclass_file, staff_id)
               VALUES ('$title', '$description', '$video', '$staff_id')";
    if($Con->query($insert)){
        echo "<script>alert('Recorded Class Added Successfully');</script>";
    } else {
        echo "<script>alert('Error Adding Recorded Class');</script>";
    }
}

if(isset($_GET['id']))
{
    $del = "delete from tbl_recordedclass where recordedclass_id=".$_GET['id'];
    if($Con->query($del)){
        echo "<script>alert('Recorded Class Deleted Successfully');</script>";
        echo "<script>window.location='AddRecordedClass.php';</script>";
    } else {
        echo "<script>alert('Error Deleting Recorded Class');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Recorded Class</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f0f2f5;
    
}
h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}
/* Form Styling */
.form-container {
    background-color: #fff;
    padding: 30px 40px;
    border-radius: 12px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    width: 400px;
    margin: 0 auto 40px auto;
}
.form-group {
    margin-bottom: 15px;
}
.form-group label {
    display: block;
    margin-bottom: 6px;
    color: #555;
    font-weight: 500;
}
.form-group input[type="text"],
.form-group textarea,
.form-group input[type="file"] {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: 0.3s;
}
.form-group input[type="text"]:focus,
.form-group textarea:focus,
.form-group input[type="file"]:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0,123,255,0.3);
}
textarea {
    resize: vertical;
    min-height: 80px;
}
.submit-btn {
    width: 100%;
    padding: 12px;
    background-color: #007bff;
    color: #fff;
    font-size: 16px;
    font-weight: 500;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}
.submit-btn:hover {
    background-color: #0056b3;
}

/* Table Styling */
.table-container {
    max-width: 900px;
    margin: 0 auto;
    background-color: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}
.table-container table {
    width: 100%;
    border-collapse: collapse;
}
.table-container th, .table-container td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}
.table-container th {
    background-color: #007bff;
    color: #fff;
    border-radius: 8px 8px 0 0;
}
.table-container tr:hover {
    background-color: #f1f1f1;
}
.video-player {
    width: 200px;
    height: 120px;
}
.delete-btn {
    display: inline-block;
    padding: 6px 12px;
    background-color: #dc3545;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    transition: 0.3s;
}
.delete-btn:hover {
    background-color: #b02a37;
}
</style>
</head>
<body>

<div class="form-container">
    <h2>Add Recorded Class</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="recordedclass_title">Class Title</label>
            <input type="text" id="recordedclass_title" name="recordedclass_title" required>
        </div>
        <div class="form-group">
            <label for="recordedclass_description">Description</label>
            <textarea id="recordedclass_description" name="recordedclass_description" required></textarea>
        </div>
        <div class="form-group">
            <label for="recordedclass_file">Upload Video</label>
            <input type="file" id="recordedclass_file" name="recordedclass_file" required>
        </div>
        <button type="submit" name="submit" class="submit-btn">Add Class</button>
    </form>
</div>

<div class="table-container">
    <h2>Uploaded Classes</h2>
    <table>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Description</th>
            <th>Video</th>
            <th>Action</th>
        </tr>
        <?php
        $sel = "SELECT * FROM tbl_recordedclass WHERE staff_id='".$_SESSION['sid']."'";
        $qry = $Con->query($sel);
        $i=0;
        while($datas=$qry->fetch_assoc())
            {
            $i++;
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $datas['recordedclass_title']; ?></td>
            <td><?php echo $datas['recordedclass_description']; ?></td>
            <td>
                <video class="video-player" controls>
                    <source src="../Assets/RecordedClass/<?php echo $datas['recordedclass_file']; ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </td>
            <td><a class="delete-btn" href="AddRecordedClass.php?id=<?php echo $datas['recordedclass_id']; ?>">Delete</a></td>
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