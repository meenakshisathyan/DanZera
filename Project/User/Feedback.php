<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");

if(isset($_POST["btn_submit"]))
{
    $content=$_POST['txt_content'];

    $insQry ="insert into tbl_feedback(feedback_content,student_id,feedback_date)values('".$content."','".$_SESSION['uid']."',curdate())";
    if($Con->query($insQry))
    {
    ?>
    <script>
    alert("Record Saved");
    window.location="Feedback.php";
    </script>
    <?php
    }
}

if(isset($_GET['did']))
{
    $delQry="delete from tbl_feedback where feedback_id ='".$_GET['did']."'";
    if($Con->query($delQry))
    {
    ?>
    <script>
    alert("Record deleted");
    window.location="Feedback.php";
    </script>
    <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Feedback</title>
<style>
    .body {
        font-family: "Poppins", sans-serif;
        background: #f3f6fb;
        margin: 0;
        padding: 40px 20px;
    }

    .containerx {
        max-width: 850px;
        margin: auto;
        background: #fff;
        padding: 35px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        color: #333;
        font-size: 26px;
        margin-bottom: 25px;
    }

    label {
        font-weight: 600;
        display: block;
        margin-bottom: 8px;
        color: #333;
    }

    textarea {
        width: 100%;
        border: 1px solid #ccc;
        border-radius: 8px;
        padding: 10px;
        font-size: 15px;
        resize: none;
        min-height: 100px;
        margin-bottom: 20px;
        transition: 0.3s;
    }

    textarea:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0,123,255,0.4);
        outline: none;
    }

    input[type=submit] {
        background: #007bff;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 15px;
        font-weight: 500;
        transition: 0.3s;
        display: block;
        margin: 0 auto;
    }

    input[type=submit]:hover {
        background: #0056b3;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 30px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: center;
        font-size: 14px;
    }

    th {
        background: #007bff;
        color: #fff;
        font-weight: 600;
    }

    tr:nth-child(even) {
        background: #f9f9f9;
    }

    a {
        color: #e63946;
        text-decoration: none;
        font-weight: 600;
    }

    a:hover {
        text-decoration: underline;
    }

    /* Responsive design */
    @media (max-width: 600px) {
        .container {
            padding: 25px;
        }
        table {
            font-size: 13px;
        }
        textarea {
            min-height: 80px;
        }
    }
</style>
</head>
<body>

<div class="body">
  <div class="containerx">
    <h2>💬 Student Feedback</h2>

    <form id="form1" name="form1" method="post" action="">
        <label for="txt_content">Your Feedback</label>
        <textarea name="txt_content" id="txt_content" placeholder="Share your thoughts or suggestions..." required></textarea>

        <input type="submit" name="btn_submit" id="btn_submit" value="Submit Feedback" />
    </form>

    <h3 style="text-align:center; margin-top:40px; color:#333;">🧾 Your Previous Feedback</h3>
    <table>
        <tr>
            <th>#</th>
            <th>Feedback</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php
        $i=0;
        $SelQry="select * from tbl_feedback where student_id='".$_SESSION['uid']."'";
        $result=$Con->query($SelQry);
        if($result->num_rows > 0){
            while($row=$result->fetch_assoc()){
                $i++;
        ?>
        <tr>
            <td><?php echo $i?></td>
            <td><?php echo $row['feedback_content']?></td>
            <td><?php echo $row['feedback_date']?></td>
            <td><a href="Feedback.php?did=<?php echo $row['feedback_id']?>">🗑 Delete</a></td>
        </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='4'>No feedback submitted yet.</td></tr>";
        }
        ?>
    </table>
</div>
</div>

</body>
</html>


<?php
include('Footer.php');
?>
