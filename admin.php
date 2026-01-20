<?php
//Add IP whitelist
$allowed_ips = ['127.0.0.1', '192.168.1.100']; // localhost + your LAN IP
$user_ip = $_SERVER['REMOTE_ADDR'];

if (!in_array($user_ip, $allowed_ips)) {
    header("HTTP/1.1 403 Forbidden");
    echo "Access restricted.";
    exit();
}
?>
<?php
require_once 'session_init.php';

// rest of your page code
?>


<?php
require("authcheck.php");
?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Farmers portal</title>
  <link rel="shortcut icon" type="image/png" href="./assets/images/logos/mylogo.jpg" />
  <link rel="stylesheet" href="./assets/css/styles.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    <!--  App Topstrip -->
    <div class="app-topstrip bg-success py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
  <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
    <a class="d-flex justify-content-center" href="#"></a>
  </div>

  <div class="d-lg-flex align-items-center gap-2">
    <h3 class="text-white mb-2 mb-lg-0 fs-5 text-center">Farmers Portal Dashboard</h3>
    
    <!-- ✅ Username dropdown -->
    <div class="dropdown ms-3">
      <a class="text-white text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <?php 
          session_start();
          echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest'; 
        ?>
      </a>
      <ul class="dropdown-menu dropdown-menu-end shadow">
        <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</div>

    <!-- Sidebar Start -->
    <?php
    include("sidebar.php");
    ?>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <!--  Header End -->
        <div class="container-fluid">
          <!--  Row 1 -->
            <?php
            include("visual.php");
            ?>

          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="./assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="./assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="./assets/js/sidebarmenu.js"></script>
  <script src="./assets/js/app.min.js"></script>
  <script src="./assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="./assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="./assets/js/dashboard.js"></script>
  <!-- solar icons -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>

</html>