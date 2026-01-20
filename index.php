<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5" style="max-width: 500px;">
    <?php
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

    <div class="card p-4 shadow">
      <h4 class="text-center mb-4 text-success">User Login</h4>
      <form action="login.php" method="POST">
        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" class="form-control border border-dark" id="email" name="email" required>
        </div>
        <div class="mb-4">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control border border-dark" id="password" name="password" required>
        </div>
        <div class="text-center">
          <button type="submit" class="btn btn-primary px-5">Login</button>
        </div>
      </form>
    </div>

  </div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



</body>
</html>
