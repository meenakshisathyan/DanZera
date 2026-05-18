<?php
include("../Assets/Connection/Connection.php");

// Fetch data for dashboard
$total_students = $Con->query("SELECT COUNT(*) AS total FROM tbl_student")->fetch_assoc()['total'];
$total_staff = $Con->query("SELECT COUNT(*) AS total FROM tbl_staff")->fetch_assoc()['total'];
$total_requests = $Con->query("SELECT COUNT(*) AS total FROM tbl_request")->fetch_assoc()['total'];
$total_feedbacks = $Con->query("SELECT COUNT(*) AS total FROM tbl_feedback")->fetch_assoc()['total'];

// For chart: Dance form distribution
$dance_form_data = [];
$result = $Con->query("SELECT df.danceform_name, COUNT(ds.dancesubform_id) as total FROM tbl_danceform df LEFT JOIN tbl_dancesubform ds ON df.danceform_id=ds.danceform_id GROUP BY df.danceform_name");
while($row = $result->fetch_assoc()){
    $dance_form_data[] = $row;
}

// For chart: Monthly earnings
$monthly_earnings = [];
$result = $Con->query("SELECT MONTH(payment_date) AS month, SUM(r.request_amount) AS total
FROM tbl_payment p
JOIN tbl_request r ON p.request_id=r.request_id
GROUP BY MONTH(payment_date)");
while($row = $result->fetch_assoc()){
    $monthly_earnings[$row['month']] = $row['total'];
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <!-- <link rel="shortcut icon" type="image/png" href="../Assets/Templates/Admin/src/assets/images/logos/favicon.png" /> -->
  <link rel="stylesheet" href="../Assets/Templates/Admin/src/assets/css/styles.min.css" />
  <script src="../Assets/Templates/Admin/src/assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../Assets/Templates/Admin/src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../Assets/Templates/Admin/src/assets/js/sidebarmenu.js"></script>
  <script src="../Assets/Templates/Admin/src/assets/js/app.min.js"></script>
  <script src="../Assets/Templates/Admin/src/assets/libs/apexcharts/dist/apexcharts.min.js"></script>
</head>
<body>
<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
  <!-- Sidebar -->
  <aside class="left-sidebar">
    <div>
      <div class="brand-logo d-flex align-items-center justify-content-between">
        <a href="./index.html" class="text-decoration-none">
          <h2 class="text-primary fw-bold" style="font-family: 'Poppins', sans-serif; letter-spacing: 2px; font-size: 28px;">DanZera</h2>
        </a>
        <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
          <i class="ti ti-x fs-8"></i>
        </div>
      </div>

      <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
        <ul id="sidebarnav">
          <!-- <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">Home</span></li> -->
          <li class="sidebar-item"><a class="sidebar-link" href="HomePage.php"><i class="ti ti-layout-dashboard"></i><span class="hide-menu">Dashboard</span></a></li>
          
          <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">Locations</span></li>
          <li class="sidebar-item"><a class="sidebar-link" href="District.php"><i class="ti ti-map"></i><span class="hide-menu">District</span></a></li>
          <li class="sidebar-item"><a class="sidebar-link" href="place.php"><i class="ti ti-pin"></i><span class="hide-menu">Place</span></a></li>
          
          <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">Student Management</span></li>
          <li class="sidebar-item"><a class="sidebar-link" href="Studentlist.php"><i class="ti ti-users"></i><span class="hide-menu">Student List</span></a></li>
          <li class="sidebar-item"><a class="sidebar-link" href="Viewapplications.php"><i class="ti ti-file-text"></i><span class="hide-menu">Fee Waiver</span></a></li>
          <li class="sidebar-item"><a class="sidebar-link" href="ViewUserComplaint.php"><i class="ti ti-alert-circle"></i><span class="hide-menu">Complaints</span></a></li>
          <li class="sidebar-item"><a class="sidebar-link" href="FeedBackView.php"><i class="ti ti-message-circle"></i><span class="hide-menu">Feedbacks</span></a></li>

          <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">Dance Form Management</span></li>
          <li class="sidebar-item"><a class="sidebar-link" href="DanceForm.php"><i class="ti ti-mood-happy"></i><span class="hide-menu">Dance Form Types</span></a></li>
          <li class="sidebar-item"><a class="sidebar-link" href="DanceSubForm.php"><i class="ti ti-aperture"></i><span class="hide-menu">Dance Sub Form Types</span></a></li>

          <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">Slot Management</span></li>
          <li class="sidebar-item"><a class="sidebar-link" href="Slot.php"><i class="ti ti-clock"></i><span class="hide-menu">Slot Types</span></a></li>
          <li class="sidebar-item"><a class="sidebar-link" href="Type.php"><i class="ti ti-list"></i><span class="hide-menu">Types</span></a></li>

          <li class="sidebar-item"><a class="sidebar-link" href="../Logout.php"><i class="ti ti-logout"></i><span class="hide-menu">Logout</span></a></li>
        </ul>
      </nav>
    </div>
  </aside>
  
  <!-- Main content -->
  <div class="body-wrapper">
    <header class="app-header">
      <nav class="navbar navbar-expand-lg navbar-light">
        <ul class="navbar-nav">
          <li class="nav-item d-block d-xl-none">
            <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
              <i class="ti ti-menu-2"></i>
            </a>
          </li>
          
        </ul>
      </nav>
    </header>

    <div class="container-fluid">
      <div class="row">
        <!-- Dashboard Cards -->
        <div class="col-lg-3 col-md-6">
          <div class="card">
            <div class="card-body">
              <h5>Total Students</h5>
              <h3><?php echo $total_students; ?></h3>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="card">
            <div class="card-body">
              <h5>Total Staff</h5>
              <h3><?php echo $total_staff; ?></h3>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="card">
            <div class="card-body">
              <h5>Total Requests</h5>
              <h3><?php echo $total_requests; ?></h3>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="card">
            <div class="card-body">
              <h5>Total Feedbacks</h5>
              <h3><?php echo $total_feedbacks; ?></h3>
            </div>
          </div>
        </div>
      </div>

      <!-- Charts -->
      <div class="row mt-4">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5>Monthly Earnings</h5>
              <div id="monthlyEarningsChart"></div>
            </div>
          </div>
        </div>
        <div class="col-lg-12 mt-4">
          <div class="card">
            <div class="card-body">
              <h5>Dance Form Distribution</h5>
              <div id="danceFormPieChart"></div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
var optionsLine = {
  chart: { type: 'line', height: 350 },
  series: [{
    name: 'Earnings',
    data: [
      <?php
      for($m=1;$m<=12;$m++){
        echo isset($monthly_earnings[$m])?$monthly_earnings[$m]:0;
        if($m<12) echo ",";
      }
      ?>
    ]
  }],
  xaxis: {
    categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
  }
};

var chartLine = new ApexCharts(document.querySelector("#monthlyEarningsChart"), optionsLine);
chartLine.render();

var optionsPie = {
  chart: { type: 'pie', height: 350 },
  series: [
    <?php
    foreach($dance_form_data as $df) echo $df['total'].',';
    ?>
  ],
  labels: [
    <?php
    foreach($dance_form_data as $df) echo "'".$df['danceform_name']."',";
    ?>
  ]
};

var chartPie = new ApexCharts(document.querySelector("#danceFormPieChart"), optionsPie);
chartPie.render();
</script>
</body>
</html>
