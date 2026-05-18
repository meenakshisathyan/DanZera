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
          <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">Home</span></li>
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
          <!-- <li class="sidebar-item"><a class="sidebar-link" href="SetType.php"><i class="ti ti-tag"></i><span class="hide-menu">Sub Types</span></a></li> -->
          <li class="sidebar-item"><a class="sidebar-link" href="../Logout.php"><i class="ti ti-logout"></i><span class="hide-menu">Logout</span></a></li>

        </ul>
      </nav>
    </div>
  </aside>
  
  <!-- Main content -->
  <div class="body-wrapper">
    <header class="app-header">
     
        <ul class="navbar-nav">
          <li class="nav-item d-block d-xl-none">
            <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
              <i class="ti ti-menu-2"></i>
            </a>
          </li>
          
            
           
             
            </a>
          </li>
        </ul>
      </nav>
    </header>