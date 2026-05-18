<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if(isset($_POST['btn_submit']))
{
	$district =$_POST['sel_district'];
	$place =$_POST['txt_place'];
	
	$insQry="insert into tbl_place(place_name,district_id)values('".$place."','".$district."')";
	
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("Inserted");
		</script>
        <?php
	}
}
if(isset($_GET['Did']))
{
	$delQry="delete from tbl_place where place_id =".$_GET['Did'];
	if($Con->query($delQry))
	{
		?>
        <script>
        alert("value deleted");
		window.location="Place.php";
		</script>
        <?php
	}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Manage Places | Admin Dashboard</title>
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

  select, input[type="text"] {
    flex: 2;
    padding: 10px;
    border: 1px solid #d0d7e6;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
    transition: all 0.2s ease-in-out;
  }

  select:focus, input[type="text"]:focus {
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
    min-width: 500px;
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

<h2>Manage Places</h2>

<form id="form1" name="form1" method="post" action="Place.php">
  <div class="form-container">
    <div class="form-group">
      <label for="sel_district">Select District</label>
      <select name="sel_district" id="sel_district" required>
        <option value="">Select District</option>
        <?php
		  $districtSel="select * from tbl_district";
		  $disResult=$Con->query($districtSel);
		 while($disRow=$disResult->fetch_assoc())
		  {
		  ?>
          <option value="<?php echo $disRow['district_id']?>"><?php echo $disRow['district_name']?></option>
          <?php
		  }
		  ?>
      </select>
    </div>

    <div class="form-group">
      <label for="txt_place">Place Name</label>
      <input type="text" name="txt_place" id="txt_place" required />
    </div>

    <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn-submit" />
  </div>

  <div class="table-container">
    <table>
      <tr>
        <th>SL No</th>
        <th>District</th>
        <th>Place</th>
        <th>Action</th>
      </tr>

      <?php
      $i=0;
      $SelQry="select * from tbl_place p inner join tbl_district d on d.district_id=p.district_id";
      $result=$Con->query($SelQry);
      while($row=$result->fetch_assoc())
      {
        $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $row['district_name'];?></td>
        <td><?php echo $row['place_name'];?></td>
        <td><a href="Place.php?Did=<?php echo $row['place_id']?>">Delete</a></td>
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
