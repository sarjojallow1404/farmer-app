<?php
require("authcheck.php");
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create user account</title>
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
    <!-- Sidebar Start -->
    <?php
    include("sidebar.php");
    ?>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
     
    <div class="body-wrapper-inner">
        <div class="container-fluid">
          <!--  Row 1 -->
          <?php
          session_start();
          ?>

          <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success text-center">
              <?= htmlspecialchars($_SESSION['success']); ?>
            </div>
            <?php unset($_SESSION['success']); ?>
          <?php endif; ?>

          <?php if (!empty($_SESSION['errors'])): ?>
            <?php foreach ($_SESSION['errors'] as $error): ?>
              <div class="alert alert-danger text-center">
                <?= htmlspecialchars($error); ?>
              </div>
            <?php endforeach; ?>
            <?php unset($_SESSION['errors']); ?>
          <?php endif; ?>
          <div class="container">
              <div class="card shadow rounded">
                <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Register Account</h4>
              </div>

              <div class="card-body">
                <form action="account.php" method="POST">
                    <table class="table table-borderless">
                      <tbody>
                        <tr>
                          <th style="width: 150px;">
                            <label for="fullname" class="form-label">Full Name</label>
                          </th>
                          <td>
                            <input type="text" class="form-control" id="fullname" name="fullname" required style="border: 1px solid #000;">
                          </td>
                        </tr>
                        <tr>
                          <th>
                            <label for="email" class="form-label">Email</label>
                          </th>
                          <td>
                            <input type="email" class="form-control" id="email" name="email" required style="border: 1px solid #000;">
                          </td>
                        </tr>
                        <tr>
                          <th>
                            <label for="password" class="form-label">Password</label>
                          </th>
                          <td>
                            <input type="password" class="form-control" id="password" name="password" required style="border: 1px solid #000;">
                          </td>
                        </tr>
                        <tr>
                          <th>
                            <label for="role" class="form-label">Role</label>
                          </th>
                          <td>
                            <select class="form-select" id="role" name="role" required style="border: 1px solid #000;">
                              <option value="" disabled selected>Select Role</option>
                              <option value="admin">Admin</option>
                              <option value="editor">Editor</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td></td>
                          <td class="text-center">
                            <button type="submit" class="btn btn-success">Register</button>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </form>
              </div>
            </div>
          </div>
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
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>

</html>