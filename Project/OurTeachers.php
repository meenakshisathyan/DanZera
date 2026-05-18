<?php
include("Assets/Connection/Connection.php");
include("Head.php");

// Fetch staff details with place and district
$query = "
    SELECT s.staff_id, s.staff_name, s.staff_email, s.staff_contact, 
           s.staff_address, s.staff_photo, 
           p.place_name, d.district_name
    FROM tbl_staff s
    INNER JOIN tbl_place p ON s.place_id = p.place_id
    INNER JOIN tbl_district d ON p.district_id = d.district_id
";
;
$result =$Con->query($query) ;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Our Teachers</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* body {
      background: #f8f9fa;
      font-family: "Poppins", sans-serif;
    } */
    .teacher-card {
      border-radius: 15px;
      box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    .teacher-card:hover {
      transform: translateY(-5px);
    }
    .teacher-photo {
      height: 250px;
      object-fit: cover;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
    }
    .card-title {
      font-weight: 600;
      font-size: 1.3rem;
    }
    .card-text {
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <h1 class="text-center mb-5">Meet Our Teachers</h1>
  <div class="row g-4">

    <?php while($row = $result->fetch_assoc()) { ?>
      <div class="col-md-4">
        <div class="card teacher-card">
          <img src="Assets/Files/UserDocs/<?php echo $row['staff_photo']; ?>" class="teacher-photo" alt="Teacher Photo">
          <div class="card-body text-center">
            <h5 class="card-title"><?php echo $row['staff_name']; ?></h5>
            <p class="card-text"><strong>Email:</strong> <?php echo $row['staff_email']; ?></p>
            <p class="card-text"><strong>Contact:</strong> <?php echo $row['staff_contact']; ?></p>
              <!-- <?php echo $row['place_name'] . ", " . $row['district_name']; ?> -->
            </p>
          </div>
        </div>
      </div>
    <?php } ?>

  </div>
</div>

</body>
</html>
<?php
include("Foot.php");
?>