
<?php
error_reporting(0);
?><?php
require("authcheck.php");
?>

<?php
require_once 'session_init.php';

// rest of your page code
?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>add farmer</title>
  <link rel="shortcut icon" type="image/png" href="./assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="./assets/css/styles.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    <!--  App Topstrip -->
    <div class="app-topstrip bg-success py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
        <a class="d-flex justify-content-center" href="#">
        </a>

        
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
        <div class="d-flex align-items-center justify-content-center gap-2">
          
          
        </div>
      </div>

    </div>
    <?php
   include("sidebar.php");
   ?>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">

        <div class="container-fluid">
          <!--  Row 1 -->
       <?php
      session_start();

      // ✅ Display Success Message
      if (isset($_SESSION['success'])) {
          echo '<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                  <div class="d-flex align-items-center">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle me-2">
                          <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                          <polyline points="22 4 12 14.01 9 11.01"></polyline>
                      </svg>
                      <strong></strong> ' . $_SESSION['success'] . '
                  </div>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
          unset($_SESSION['success']);
      }

      // ✅ Display Error Messages
      if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
          foreach ($_SESSION['errors'] as $error) {
              echo '<div class="alert alert-danger alert-dismissible fade show mb-2" role="alert">
                      <div class="d-flex align-items-center">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-triangle me-2">
                              <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                              <line x1="12" y1="9" x2="12" y2="13"></line>
                              <line x1="12" y1="17" x2="12.01" y2="17"></line>
                          </svg>
                          <strong></strong> ' . $error . '
                      </div>
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
          }
          unset($_SESSION['errors']);
      }
      ?>

      <?php

include("connection.php");
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Add Farmer</title>
  <!-- Bootstrap Select CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">

<!-- Bootstrap Select JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    $('.selectpicker').selectpicker();
  });
</script>

  <script>
    // Load Districts when Region is selected
    function loadDistricts(region_id) {
      if(region_id === "") {
        document.getElementById("districtDiv").innerHTML = "<select><option>Select District</option></select>";
        document.getElementById("villageDiv").innerHTML = "<select><option>Select Village</option></select>";
        return;
      }
      var xhr = new XMLHttpRequest();
      xhr.onreadystatechange = function() {
        if(xhr.readyState === 4 && xhr.status === 200) {
          document.getElementById("districtDiv").innerHTML = xhr.responseText;
          document.getElementById("villageDiv").innerHTML = "<select><option>Select Village</option></select>";
        }
      };
      xhr.open("GET", "load_districts.php?region_id=" + region_id, true);
      xhr.send();
    }

    // Load Villages when District is selected
    function loadVillages(district_id) {
      if(district_id === "") {
        document.getElementById("villageDiv").innerHTML = "<select><option>Select Village</option></select>";
        return;
      }
      var xhr = new XMLHttpRequest();
      xhr.onreadystatechange = function() {
        if(xhr.readyState === 4 && xhr.status === 200) {
          document.getElementById("villageDiv").innerHTML = xhr.responseText;
        }
      };
      xhr.open("GET", "load_villages.php?district_id=" + district_id, true);
      xhr.send();
    }
  </script>
</head>
<body>

<div class="container card-container">
  <div class="card shadow">
    <div class="card-header bg-success bg-opacity-25 text-success text-center">
  <h4 class="mb-0">Add Farmer</h4>
</div>

    <div class="card-body">
      <!-- Display Success -->
      <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= $_SESSION['success']; unset($_SESSION['success']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Display Errors -->
      <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
        <?php foreach ($_SESSION['errors'] as $error): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endforeach; unset($_SESSION['errors']); ?>
      <?php endif; ?>

      <form action="save_farmer.php" method="POST">
        <div class="row g-3">
          <!-- First Name -->
          <div class="col-md-6">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control" required>
          </div>

          <!-- Last Name -->
          <div class="col-md-6">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control" required>
          </div>

          <!-- Phone -->
         <div class="mb-3">
            <label for="phone" class="form-label">Phone:</label>
            <input type="text" 
                  class="form-control <?php echo isset($_SESSION['errors']['phone']) ? 'is-invalid' : ''; ?>" 
                  id="phone" 
                  name="phone" 
                  value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" 
                  required>
            <?php if(isset($_SESSION['errors']['phone'])): ?>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['errors']['phone']; ?>
                </div>
            <?php endif; ?>
          </div>

          <!-- Age -->
          <div class="col-md-6">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control">
          </div>

          <!-- Region -->
          <div class="col-md-6">
            <label class="form-label">Region</label>
            <select name="region_id" class="form-select" onchange="loadDistricts(this.value)" required>
              <option value="">Select Region</option>
              <?php
                $sql = "SELECT region_id, region_name FROM regions ORDER BY region_name";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                    echo "<option value='".$row['region_id']."'>".$row['region_name']."</option>";
                  }
                }
              ?>
            </select>
          </div>

          <!-- District -->
          <div class="col-md-6">
            <label class="form-label">District</label>
            <div id="districtDiv">
              <select class="form-select"><option>Select District</option></select>
            </div>
          </div>

          <!-- Village -->
          <div class="col-md-6">
            <label class="form-label">Village</label>
            <div id="villageDiv">
              <select class="form-select"><option>Select Village</option></select>
            </div>
          </div>

          <!-- Language -->
          <div class="col-md-6">
            <label class="form-label">Language</label>
            <select name="language_id" class="form-select" required>
              <option value="">Select Language</option>
              <?php
                $res = $conn->query("SELECT language_id, language_name FROM languages ORDER BY language_name");
                while($row = $res->fetch_assoc()){
                    echo "<option value='".$row['language_id']."'>".$row['language_name']."</option>";
                }
              ?>
            </select>
          </div>

          <!-- Crops -->
            <!-- ✅ Bootstrap 5 CSS -->
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

            <!-- ✅ Bootstrap Select CSS -->
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">

            <div class="col-md-6">
              <label class="form-label">Crops</label>
              <select name="crop_ids[]" 
                      class="selectpicker form-control" 
                      multiple 
                      data-live-search="true" 
                      title="Select Crops">
                <?php
                  include("connection.php");
                  $crop_res = $conn->query("SELECT crop_id, crop_name FROM crops ORDER BY crop_name");
                  while($row = $crop_res->fetch_assoc()){
                      echo "<option value='".$row['crop_id']."'>".$row['crop_name']."</option>";
                  }
                ?>
              </select>
            </div>

            <!-- ✅ jQuery (needed by Bootstrap Select) -->
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

            <!-- ✅ Bootstrap 5 JS -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

            <!-- ✅ Bootstrap Select JS -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

            <script>
              $(document).ready(function(){
                $('.selectpicker').selectpicker();
              });
            </script>






          <input type="hidden" name="created_by" value="1">
        </div>

        <button type="submit" class="btn btn-success w-100 mt-4">Save Farmer</button>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


        
        
        </div>     
      </div>
    </div>
  </div>
</div>
</div>   








<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>