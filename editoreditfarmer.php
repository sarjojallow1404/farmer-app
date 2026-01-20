<?php
require("authcheck.php");
?>

<?php
require_once 'session_init.php';

// rest of your page code
?>

<?php
include("connection.php");
session_start();

// ✅ Get farmer ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Farmer ID is missing.");
}
$farmer_id = (int)$_GET['id'];

// ✅ Fetch farmer details with joins
$sql = "SELECT 
            f.farmer_id, f.first_name, f.last_name, f.phone, f.age, 
            f.region_id, f.district_id, f.village_id, f.language_id,
            f.status
        FROM farmers f
        WHERE f.farmer_id = $farmer_id";

$result = $conn->query($sql);
if (!$result || $result->num_rows === 0) {
    die("Farmer not found.");
}
$farmer = $result->fetch_assoc();

// ✅ Fetch dropdown data
$regions   = $conn->query("SELECT * FROM regions ORDER BY region_name");
$districts = $conn->query("SELECT * FROM districts WHERE region_id = {$farmer['region_id']} ORDER BY district_name");
$villages  = $conn->query("SELECT * FROM villages WHERE district_id = {$farmer['district_id']} ORDER BY village_name");
$languages = $conn->query("SELECT * FROM languages ORDER BY language_name");
$crops     = $conn->query("SELECT * FROM crops ORDER BY crop_name");

// ✅ Get farmer’s crops
$current_crops_res = $conn->query("SELECT crop_id FROM farmer_crops WHERE farmer_id = $farmer_id");
$current_crops = [];
while ($row = $current_crops_res->fetch_assoc()) {
    $current_crops[] = $row['crop_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Farmer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ Bootstrap Select CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">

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
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4 text-primary text-center">Edit Farmer</h3>
    <form action="updatefarmer.php" method="POST" class="card p-4 shadow">
        <input type="hidden" name="farmer_id" value="<?= $farmer['farmer_id'] ?>">

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">First Name</label>
                <input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($farmer['first_name']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Last Name</label>
                <input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($farmer['last_name']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($farmer['phone']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Age</label>
                <input type="number" class="form-control" name="age" value="<?= $farmer['age'] ?>" required>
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
                    $selected = ($farmer['region_id'] == $row['region_id']) ? "selected" : "";
                    echo "<option value='".$row['region_id']."' $selected>".$row['region_name']."</option>";
                    }
                }
                ?>
            </select>
            </div>

            <!-- District -->
            <div class="col-md-6">
            <label class="form-label">District</label>
            <div id="districtDiv">
                <select name="district_id" class="form-select" onchange="loadVillages(this.value)" required>
                <option value="">Select District</option>
                <?php
                    if ($districts && $districts->num_rows > 0) {
                    while ($row = $districts->fetch_assoc()) {
                        $selected = ($farmer['district_id'] == $row['district_id']) ? "selected" : "";
                        echo "<option value='".$row['district_id']."' $selected>".$row['district_name']."</option>";
                    }
                    }
                ?>
                </select>
            </div>
            </div>

            <!-- Village -->
            <div class="col-md-6">
            <label class="form-label">Village</label>
            <div id="villageDiv">
                <select name="village_id" class="form-select" required>
                <option value="">Select Village</option>
                <?php
                    if ($villages && $villages->num_rows > 0) {
                    while ($row = $villages->fetch_assoc()) {
                        $selected = ($farmer['village_id'] == $row['village_id']) ? "selected" : "";
                        echo "<option value='".$row['village_id']."' $selected>".$row['village_name']."</option>";
                    }
                    }
                ?>
                </select>
            </div>
            </div>


            <!-- ✅ Languages -->
            <div class="col-md-6">
                <label class="form-label">Language</label>
                <select class="form-select" name="language_id" required>
                    <?php while ($lang = $languages->fetch_assoc()): ?>
                        <option value="<?= $lang['language_id'] ?>" <?= $farmer['language_id'] == $lang['language_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($lang['language_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- ✅ Crops multiple select with ticks -->
            <div class="col-md-6">
                <label class="form-label">Crops</label>
                <select name="crop_ids[]" class="selectpicker form-control" multiple data-live-search="true" title="Select Crops">
                    <?php while ($row = $crops->fetch_assoc()): ?>
                        <option value="<?= $row['crop_id'] ?>" <?= in_array($row['crop_id'], $current_crops) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($row['crop_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- ✅ Status -->
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" required>
                    <option value="active" <?= $farmer['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $farmer['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            <a href="viewfarmers.php" class="btn btn-secondary me-2">Cancel</a>
            <button type="submit" class="btn btn-success">Update Farmer</button>
        </div>
    </form>
</div>

<!-- ✅ jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ Bootstrap Select JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

<script>
$(document).ready(function(){
    $('.selectpicker').selectpicker();
});
</script>
</body>
</html>
