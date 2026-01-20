<?php
require("authcheck.php");
?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>farmers</title>
  <link rel="shortcut icon" type="image/png" href="./assets/images/logos/mylogo.jpg" />
  <link rel="stylesheet" href="./assets/css/styles.min.css" />
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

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
      <!--  Header End -->
        <div class="container-fluid">
          <!--  Row 1 -->
<?php
session_start();
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <strong>✅ </strong> ' . $_SESSION['success'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <strong>❌ </strong> ' . $_SESSION['error'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
    unset($_SESSION['error']);
}
?>


          
<?php
// Database connection
include("connection.php");

// SQL query with JOINs
$sql = "
    SELECT 
        f.farmer_id,
        CONCAT(f.first_name, ' ', f.last_name) AS full_name,
        f.phone,
        f.age,
        f.status,
        FROM_UNIXTIME(f.created_at) AS created_date,
        u.username AS created_by,
        r.region_name,
        d.district_name,
        v.village_name,
        l.language_name,
        GROUP_CONCAT(c.crop_name SEPARATOR ', ') AS crops
    FROM farmers f
    JOIN users u ON f.created_by = u.user_id
    JOIN regions r ON f.region_id = r.region_id
    JOIN districts d ON f.district_id = d.district_id
    JOIN villages v ON f.village_id = v.village_id
    JOIN languages l ON f.language_id = l.language_id
    LEFT JOIN farmer_crops fc ON f.farmer_id = fc.farmer_id
    LEFT JOIN crops c ON fc.crop_id = c.crop_id
    GROUP BY f.farmer_id
    ORDER BY f.farmer_id ASC
";

$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmers List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Reduce padding and font size */
        table.table-sm td, 
        table.table-sm th {
            padding: 0.25rem !important;
            font-size: 0.75rem;
        }
        /* Make Edit button even smaller */
        .btn-icon {
            padding: 0.15rem 0.3rem;
            font-size: 0.75rem;
        }
    </style>
</head>
<body class="bg-light p-3">
    
    <div class="container">

        <h4 class="text-center mb-3">Farmers List</h4>
        <!-- Custom search + pages info -->
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="input-group input-group-sm w-50">
                <input id="customSearch" type="search" class="form-control" placeholder="Search farmers (press Enter or click Search)">
                <button id="searchBtn" class="btn btn-primary">Search</button>
                <button id="clearBtn" class="btn btn-secondary ms-1">Clear</button>
              </div>

              <div class="text-end">
                <span id="pageInfo" class="badge bg-info text-dark">Page 0 of 0 (Total 0)</span>
              </div>
            </div>

                
                    <?php if ($result->num_rows > 0): ?>
                        <div class="table-responsive">
            <table id="usersTable" class="table table-sm table-bordered table-striped table-hover align-middle text-center">
                                <thead class="table-success">
                                    <tr>
                                        <th>ID</th>
                                        <th>Full Name</th>
                                        <th>Phone</th>
                                        <th>Age</th>
                                        <th>Language</th>
                                        <th>Region</th>
                                        <th>District</th>
                                        <th>Village</th>
                                        <th>Crops</th>
                                        <th>Status</th>
                                        <th>Created By</th>
                                        <th>Created At</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= $row['farmer_id'] ?></td>
                                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                                            <td><?= htmlspecialchars($row['phone']) ?></td>
                                            <td><?= $row['age'] ?></td>
                                            <td><?= htmlspecialchars($row['language_name']) ?></td>
                                            <td><?= htmlspecialchars($row['region_name']) ?></td>
                                            <td><?= htmlspecialchars($row['district_name']) ?></td>
                                            <td><?= htmlspecialchars($row['village_name']) ?></td>
                                            <td><?= htmlspecialchars($row['crops'] ?? 'None') ?></td> <!-- ✅ Show crops -->
                                            <td class="text-center">
                                                <span class="badge <?= $row['status'] === 'active' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                                    <?= ucfirst($row['status']) ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($row['created_by']) ?></td>
                                            <td><?= $row['created_date'] ?></td>
                                            <td>
                                                <a href="editfarmer.php?id=<?= $row['farmer_id'] ?>" class="btn btn-warning btn-icon" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning text-center">No farmers found.</div>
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
   <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize DataTable on the table with id="usersTable"
    var table = $('#usersTable').DataTable({
        paging: true,
        searching: true,      // we keep searching enabled so API works, but hide default input via dom below
        ordering: true,
        info: true,
        pageLength: 10,
        order: [[0, "asc"]],
        // remove default datatables search box: omit 'f' from dom
        // 'l' = page length, 'r' = processing, 't' = table, 'i' = info, 'p' = pagination
        dom: 'lrtip'
    });

    // Update the page info badge
    function updatePageInfo() {
        var info = table.page.info();
        // pages is total pages given current search/filter, page is zero-based
        $('#pageInfo').text('Page ' + (info.page + 1) + ' of ' + info.pages + ' (Total ' + info.recordsDisplay + ')');
    }

    // initial update
    updatePageInfo();

    // update whenever table is redrawn (paging, search, order, etc.)
    table.on('draw', function() {
        updatePageInfo();
    });

    // Search button click -> perform search
    $('#searchBtn').on('click', function() {
        var q = $('#customSearch').val();
        table.search(q).draw();
    });

    // Enter in input -> perform search
    $('#customSearch').on('keyup', function(e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
            table.search(this.value).draw();
        }
    });

    // Clear button -> clear input and reset search
    $('#clearBtn').on('click', function() {
        $('#customSearch').val('');
        table.search('').draw();
    });

    // Optional: update page info on page change, search etc. (already handled by draw event)
});
</script>

  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>

</html>