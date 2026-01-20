<?php
require("authcheck.php");
?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>accounts</title>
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
    <!-- Sidebar Start -->
    <?php 
    include("sidebar.php");
    ?>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      
        <div class="container-fluid">
          <!--  Row 1 -->

          
<?php
include("connection.php"); // Database connection

// Fetch users
$sql = "SELECT user_id, username, email, role, status, FROM_UNIXTIME(created_at) AS created_date 
        FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Match farmers table styling */
        table.table-sm td, 
        table.table-sm th {
            padding: 0.4rem !important;
            font-size: 0.78rem;
            vertical-align: middle !important;
        }
        .btn-icon {
            padding: 0.2rem 0.35rem;
            font-size: 0.8rem;
        }
    </style>
</head>
<body class="bg-light p-3">
<div class="container">
    <h4 class="mb-3 text-primary text-center">Registered Accounts</h4>
    
    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
<table id="usersTable" class="table table-sm table-bordered table-striped table-hover align-middle text-center">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Edit</th>
                        <th>Disable</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['user_id'] ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= ucfirst($row['role']) ?></td>
                            <td>
                                <span class="badge <?= $row['status'] === 'active' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td><?= $row['created_date'] ?></td>
                            <td>
                                <a href="edituser.php?id=<?= $row['user_id'] ?>" 
                                   class="btn btn-warning btn-icon" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                            <td>
                                <?php if ($row['status'] === 'active'): ?>
                                    <a href="disableuser.php?id=<?= $row['user_id'] ?>" 
                                       class="btn btn-danger btn-icon"
                                       title="Disable"
                                       onclick="return confirm('Are you sure you want to disable this account?');">
                                       <i class="bi bi-person-dash"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="enableuser.php?id=<?= $row['user_id'] ?>" 
                                       class="btn btn-success btn-icon"
                                       title="Enable"
                                       onclick="return confirm('Enable this account?');">
                                       <i class="bi bi-person-check"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">No users found.</div>
    <?php endif; ?>
</div>

</body>
</html>

<?php
$conn->close();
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
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
        "order": [[0, "asc"]] // Default order by ID ascending
    });
});
</script>

</body>

</html>