<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
$district="";
$eid=0;

if(isset($_POST["btn_submit"]))
{
$district =$_POST["txt_district"];
$eid=$_POST['txt_eid'];
if($eid==0)
{
	$insQry ="insert into tbl_district(district_name)values('".$district."')";
	if($Con->query($insQry))
	  {
		?>
		<script>
		alert("values Inserted");
		</script>
		<?php
	   }
	
	}
else
{
	$upQry="update tbl_district set district_name='".$district."' where district_id='".$eid."' ";
	if($Con->query($upQry))
	{
		?>
        <script>
		alert("value updated");
		window.location="District.php";
		</script>
        <?php
	}
}
}
if(isset($_GET['did']))
{
	$delQry="delete from tbl_district where district_id =".$_GET['did'];
	if($Con->query($delQry))
	{
		?>
        <script>
        alert("value deleted");
		window.location="District.php";
		</script>
        <?php
	}
}
if(isset($_GET['eid']))
{
	$editSel="Select * from tbl_district where district_id='".$_GET['eid']."'";
	$editResult=$Con->query($editSel);
	$editRow=$editResult->fetch_assoc();
	$district=$editRow['district_name'];
	$eid=$editRow['district_id'];
}
	
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>District | Admin Dashboard</title>
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background-color: #ffffff;
    margin: 0;
    padding: 30px;
  }

  h2 {
    text-align: center;
    color: #007bff;
    margin-bottom: 25px;
    letter-spacing: 0.5px;
  }

  .form-container, .table-container {
    background: #fff;
    border-radius: 12px;
    padding: 25px 30px;
    margin: 0 auto 40px;
    max-width: 700px;
    box-shadow: 0 4px 20px rgba(0,123,255,0.1);
  }

  .form-group {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
  }

  .form-group label {
    flex: 1;
    font-weight: 600;
    color: #333;
  }

  .form-group input[type="text"] {
    flex: 2;
    padding: 10px;
    border: 1px solid #d0d7e6;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
    transition: all 0.2s ease-in-out;
  }

  .form-group input[type="text"]:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0,123,255,0.2);
  }

  .btn-submit {
    display: block;
    width: 100%;
    background-color: #007bff;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
  }

  .btn-submit:hover {
    background-color: #0056d6;
  }

  .table-container table {
    width: 100%;
    border-collapse: collapse;
    min-width: 400px;
  }

  .table-container th, .table-container td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #e6e6e6;
  }

  .table-container th {
    background-color: #007bff;
    color: #fff;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 0.5px;
  }

  .table-container tr:nth-child(even) {
    background-color: #f9fbff;
  }

  .table-container tr:hover {
    background-color: #f1f7ff;
    transition: 0.2s;
  }

  a {
    text-decoration: none;
    color: #007bff;
    font-weight: 600;
    margin: 0 5px;
  }

  a:hover {
    text-decoration: underline;
  }

  @media (max-width: 768px) {
    .form-group {
      flex-direction: column;
      align-items: flex-start;
    }

    .form-group label {
      margin-bottom: 8px;
    }

    .btn-submit {
      font-size: 14px;
    }
  }
</style>
</head>

<body>

<h2>Manage Districts</h2>

<form id="form1" name="form1" method="post" action="">
  <div class="form-container">
    <div class="form-group">
      <label for="txt_district">District Name</label>
      <input type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid ?>"/>
      <input type="text" name="txt_district" id="txt_district" value="<?php echo $district ?>" required />
    </div>

    <input type="submit" name="btn_submit" id="submit" value="Submit" class="btn-submit" />
  </div>

  <div class="table-container">
    <table>
      <tr>
        <th>SL No</th>
        <th>District Name</th>
        <th>Action</th>
      </tr>

      <?php
      $i=0;
      $SelQry="select * from tbl_district";
      $result=$Con->query($SelQry);
      while($row=$result->fetch_assoc())
      {
        $i++;
      ?>
      <tr>
        <td><?php echo $i?></td>
        <td><?php echo $row['district_name'];?></td>
        <td>
          <a href="District.php?did=<?php echo $row['district_id']?>">Delete</a> |
          <a href="District.php?eid=<?php echo $row['district_id']?>">Edit</a>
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
<?php
include('Footer.php');
?>
