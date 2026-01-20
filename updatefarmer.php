<?php
include("connection.php");

require_once 'session_init.php';

// rest of your page code


session_start();

$farmer_id   = (int)$_POST['farmer_id'];
$first_name  = $conn->real_escape_string($_POST['first_name']);
$last_name   = $conn->real_escape_string($_POST['last_name']);
$phone       = $conn->real_escape_string($_POST['phone']);
$age         = (int)$_POST['age'];
$region_id   = (int)$_POST['region_id'];
$district_id = (int)$_POST['district_id'];
$village_id  = (int)$_POST['village_id'];
$language_id = (int)$_POST['language_id'];
$status      = $conn->real_escape_string($_POST['status']);
$crop_ids    = $_POST['crop_ids'] ?? []; // ✅ array of selected crops

// ✅ Update farmer main record
$update = "UPDATE farmers SET
    first_name   = '$first_name',
    last_name    = '$last_name',
    phone        = '$phone',
    age          = $age,
    region_id    = $region_id,
    district_id  = $district_id,
    village_id   = $village_id,
    language_id  = $language_id,
    status       = '$status'
    WHERE farmer_id = $farmer_id";

if ($conn->query($update)) {

    // ✅ Update farmer crops
    $conn->query("DELETE FROM farmer_crops WHERE farmer_id = $farmer_id");

    if (!empty($crop_ids)) {
        $insert_stmt = $conn->prepare("INSERT INTO farmer_crops (farmer_id, crop_id) VALUES (?, ?)");
        foreach ($crop_ids as $crop_id) {
            $crop_id = (int)$crop_id;
            $insert_stmt->bind_param("ii", $farmer_id, $crop_id);
            $insert_stmt->execute();
        }
        $insert_stmt->close();
    }

    $_SESSION['success'] = "Farmer updated successfully.";
    header("Location: viewfarmers.php");
    exit;
} else {
    $_SESSION['error'] = "Update failed: " . $conn->error;
    header("Location: editfarmer.php?id=" . $farmer_id);
    exit;
}
?>
